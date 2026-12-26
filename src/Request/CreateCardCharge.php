<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use OlverTech\AbacatePay\Enum\PaymentMethod;
use SensitiveParameter;

/**
 * Cobrança no cartão, com o token do abacatepay.js ou com um cartão salvo.
 *
 * A API ignora `externalId` no cartão: não há chave de idempotência, e o SDK nunca repete este pedido depois
 * de uma falha de rede ou de servidor.
 */
final readonly class CreateCardCharge extends Payload implements TransparentRequest
{
    /**
     * @param array<string, string>|null $metadata
     */
    private function __construct(
        public int $amount,
        public ChargeCustomer $customer,
        #[SensitiveParameter]
        private ?string $token,
        #[SensitiveParameter]
        private ?string $cardToken,
        public ?int $installmentCount,
        public ?string $coupon,
        public ?bool $passFeesToCustomer,
        public ?array $metadata,
    ) {
    }

    /**
     * Primeira compra: usa o token `ctok_`, que vale 60 segundos e uma única cobrança.
     *
     * @param array<string, string>|null $metadata
     */
    public static function withToken(
        int $amount,
        #[SensitiveParameter]
        string $token,
        ChargeCustomer $customer,
        ?int $installmentCount = null,
        ?string $coupon = null,
        ?bool $passFeesToCustomer = null,
        ?array $metadata = null,
    ): self {
        return new self($amount, $customer, $token, null, $installmentCount, $coupon, $passFeesToCustomer, $metadata);
    }

    /**
     * Cobrança de um cartão salvo: usa o `cardToken` devolvido numa cobrança anterior.
     *
     * @param array<string, string>|null $metadata
     */
    public static function withSavedCard(
        int $amount,
        #[SensitiveParameter]
        string $cardToken,
        ChargeCustomer $customer,
        ?int $installmentCount = null,
        ?string $coupon = null,
        ?bool $passFeesToCustomer = null,
        ?array $metadata = null,
    ): self {
        return new self(
            $amount,
            $customer,
            null,
            $cardToken,
            $installmentCount,
            $coupon,
            $passFeesToCustomer,
            $metadata,
        );
    }

    public function method(): PaymentMethod
    {
        return PaymentMethod::Card;
    }

    public function isIdempotent(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        return self::filled([
            'amount' => $this->amount,
            'customer' => $this->customer,
            'token' => $this->token,
            'cardToken' => $this->cardToken,
            'installmentCount' => $this->installmentCount,
            'coupon' => $this->coupon,
            'passFeesToCustomer' => $this->passFeesToCustomer,
            'metadata' => self::map($this->metadata),
        ]);
    }
}
