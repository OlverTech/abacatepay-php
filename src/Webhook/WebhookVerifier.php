<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Webhook;

use OlverTech\AbacatePay\Exception\InvalidInputException;
use OlverTech\AbacatePay\Exception\UnexpectedResponseException;
use OlverTech\AbacatePay\Exception\WebhookVerificationException;
use SensitiveParameter;

/**
 * Confere a origem e a integridade de um webhook antes de abrir o evento.
 *
 * São duas provas, e as duas são obrigatórias: o secret, que só a loja e a AbacatePay conhecem, prova a
 * origem; a assinatura usa uma chave pública, igual para todas as contas, e só prova que o corpo está intacto.
 */
final readonly class WebhookVerifier
{
    public const string SIGNATURE_HEADER = 'X-Webhook-Signature';

    public const string SECRET_HEADER = 'X-Webhook-Secret';

    public const string SECRET_QUERY = 'webhookSecret';

    /** Chave pública da AbacatePay, publicada na documentação. Não é segredo. */
    public const string PUBLIC_KEY = 't9dXRhHHo3yDEj5pVDYz0frf7q6bMKyMRmxxCPIPp3RCplBfXRxqlC6ZpiWmOqj4L63qEaeUOtrCI8P0'
        . 'VMUgo6iIga2ri9ogaHFs0WIIywSMg0q7RmBfybe1E5XJcfC4IW3alNqym0tXoAKkzvfEjZxV6bE0oG2z'
        . 'JrNNYmUCKZyV0KZ3JS8Votf9EAWWYdiDkMkpbMdPggfh1EqHlVkMiTady6jOR3hyzGEHrIz2Ret0xHKM'
        . 'biqkr9HS1JhNHDX9';

    public function __construct(
        #[SensitiveParameter]
        private string $secret,
        private string $publicKey = self::PUBLIC_KEY,
    ) {
        if (trim($secret) === '' || $publicKey === '') {
            throw new InvalidInputException('Informe o secret do webhook.');
        }
    }

    /**
     * @param string $rawBody corpo exatamente como chegou, antes de qualquer leitura do JSON
     * @param string|null $signature header `X-Webhook-Signature`
     * @param string|null $receivedSecret header `X-Webhook-Secret` ou parâmetro `webhookSecret` da URL
     *
     * @throws WebhookVerificationException quando o secret ou a assinatura não confere
     */
    public function verify(
        string $rawBody,
        ?string $signature,
        #[SensitiveParameter]
        ?string $receivedSecret,
    ): WebhookEvent {
        if (! hash_equals($this->secret, $receivedSecret ?? '')) {
            throw new WebhookVerificationException('O secret do webhook não confere.');
        }

        $expected = base64_encode(hash_hmac('sha256', $rawBody, $this->publicKey, true));

        if (! hash_equals($expected, $signature ?? '')) {
            throw new WebhookVerificationException('A assinatura do webhook não confere.');
        }

        $payload = json_decode($rawBody, true);

        return is_array($payload)
            ? WebhookEvent::fromPayload($payload)
            : throw new UnexpectedResponseException('O corpo do webhook não é um objeto JSON.');
    }

    /**
     * @return array<string, string>
     */
    public function __debugInfo(): array
    {
        return ['secret' => '[oculto]'];
    }
}
