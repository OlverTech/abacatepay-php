<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay;

use Closure;
use JsonException;
use OlverTech\AbacatePay\Exception\ApiException;
use OlverTech\AbacatePay\Exception\AuthenticationException;
use OlverTech\AbacatePay\Exception\BusinessRuleException;
use OlverTech\AbacatePay\Exception\InvalidInputException;
use OlverTech\AbacatePay\Exception\NetworkException;
use OlverTech\AbacatePay\Exception\PermissionDeniedException;
use OlverTech\AbacatePay\Exception\RateLimitException;
use OlverTech\AbacatePay\Exception\ServerException;
use OlverTech\AbacatePay\Exception\UnexpectedResponseException;
use OlverTech\AbacatePay\Exception\ValidationException;
use OlverTech\AbacatePay\Http\Request;
use OlverTech\AbacatePay\Http\Response;
use OlverTech\AbacatePay\Http\Transport;
use OlverTech\AbacatePay\Model\Data;
use OlverTech\AbacatePay\Model\Model;
use SensitiveParameter;

/**
 * Autenticação, envelope, erros e repetição segura das chamadas.
 *
 * @internal
 */
final readonly class ApiClient
{
    private const int MAX_WAIT_SECONDS = 30;

    /** @var Closure(int): mixed */
    private Closure $sleep;

    /**
     * @param (Closure(int): mixed)|null $sleep espera em segundos; trocada nos testes
     */
    public function __construct(private Config $config, private Transport $transport, ?Closure $sleep = null)
    {
        $this->sleep = $sleep ?? sleep(...);
    }

    public function withApiKey(#[SensitiveParameter] string $apiKey): self
    {
        return new self($this->config->withApiKey($apiKey), $this->transport, $this->sleep);
    }

    /**
     * @param array<string, mixed> $query
     *
     * @return array<array-key, mixed>
     */
    public function get(string $path, array $query = []): array
    {
        return $this->object($this->call('GET', $path, $query, null, true));
    }

    /**
     * @template T of Model
     *
     * @param class-string<T> $model
     * @param array<string, mixed> $query
     *
     * @return Page<T>
     */
    public function page(string $path, string $model, array $query = []): Page
    {
        $envelope = new Data($this->call('GET', $path, $query, null, true));
        $pagination = new Data($envelope->map('pagination'));

        return new Page(
            $envelope->objects('data', $model),
            $pagination->bool('hasMore') ?? false,
            $pagination->string('next'),
            $pagination->string('before'),
            fn (string $cursor): Page => $this->page(
                $path,
                $model,
                array_diff_key(['after' => $cursor] + $query, ['before' => true]),
            ),
        );
    }

    /**
     * @param array<string, mixed> $body
     * @param bool $idempotent se a documentação garante que repetir o pedido não repete a operação
     *
     * @return array<array-key, mixed>
     */
    public function post(string $path, #[SensitiveParameter] array $body, bool $idempotent = false): array
    {
        return $this->object($this->call('POST', $path, [], $body, $idempotent));
    }

    /**
     * POST com o `id` na query e sem corpo, como nas rotas de exclusão.
     *
     * @return array<array-key, mixed>
     */
    public function postById(string $path, string $id): array
    {
        return $this->object($this->call('POST', $path, ['id' => $id], null, false));
    }

    /**
     * Igual a `postById()`, para a rota que responde sem `data`.
     */
    public function postByIdWithoutData(string $path, string $id): void
    {
        $this->call('POST', $path, ['id' => $id], null, false);
    }

    /**
     * Envia um arquivo para uma URL assinada, sem a chave da API.
     */
    public function upload(string $url, string $contentType, string $contents): void
    {
        if (parse_url($url, PHP_URL_SCHEME) !== 'https') {
            throw new InvalidInputException('A URL de envio do arquivo precisa usar HTTPS.');
        }

        $response = $this->transport->send(new Request('PUT', $url, ['Content-Type' => $contentType], $contents));

        if ($response->statusCode < 200 || $response->statusCode > 299) {
            throw new UnexpectedResponseException("O envio do arquivo foi recusado (HTTP {$response->statusCode}).");
        }
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     *
     * @return array<array-key, mixed>
     */
    private function call(
        string $method,
        string $path,
        array $query,
        #[SensitiveParameter]
        ?array $body,
        bool $repeatable,
    ): array {
        $request = $this->request($method, $path, $query, $body);

        for ($attempt = 0;; $attempt++) {
            try {
                return $this->envelope($this->transport->send($request));
            } catch (RateLimitException $exception) {
                // O limite recusa o pedido antes de processá-lo: repetir é seguro em qualquer rota.
                $wait = $exception->retryAfter ?? 2 ** $attempt;
            } catch (NetworkException | ServerException $exception) {
                if (! $repeatable) {
                    throw $exception;
                }

                $wait = 2 ** $attempt;
            }

            if ($attempt >= $this->config->maxRetries) {
                throw $exception;
            }

            ($this->sleep)(max(1, min($wait, self::MAX_WAIT_SECONDS)));
        }
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     */
    private function request(
        string $method,
        string $path,
        array $query,
        #[SensitiveParameter]
        ?array $body,
    ): Request {
        $headers = [
            'Authorization' => $this->config->authorization(),
            'Accept' => 'application/json',
            'User-Agent' => 'abacatepay-php-sdk',
        ];

        if ($body !== null) {
            $headers['Content-Type'] = 'application/json';
        }

        $query = array_map(
            static fn (mixed $value): mixed => is_bool($value) ? ($value ? 'true' : 'false') : $value,
            $query,
        );
        $url = $this->config->baseUrl . $path;

        if ($query !== []) {
            $url .= '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        }

        return new Request($method, $url, $headers, $body === null ? '' : self::encode($body));
    }

    /**
     * @param array<string, mixed> $body
     */
    private static function encode(#[SensitiveParameter] array $body): string
    {
        try {
            return json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (JsonException $exception) {
            throw new InvalidInputException("Os dados não viram JSON: {$exception->getMessage()}.");
        }
    }

    /**
     * @return array<array-key, mixed>
     */
    private function envelope(Response $response): array
    {
        $envelope = json_decode($response->body, true);
        $envelope = is_array($envelope) ? $envelope : null;
        $succeeded = $response->statusCode >= 200 && $response->statusCode < 300;

        if ($succeeded && $envelope !== null && ($envelope['success'] ?? null) === true) {
            return $envelope;
        }

        $error = $envelope['error'] ?? null;

        if ($response->statusCode >= 400 || ($succeeded && is_string($error))) {
            throw $this->error($response, is_string($error) ? $error : null);
        }

        throw new UnexpectedResponseException(
            "Resposta fora do formato documentado da AbacatePay (HTTP {$response->statusCode}).",
        );
    }

    private function error(Response $response, ?string $error): ApiException
    {
        $status = $response->statusCode;
        $message = $this->config->redact($error ?? "A AbacatePay respondeu HTTP {$status} sem descrição do erro.");
        $reset = $response->header('RateLimit-Reset');

        return match (true) {
            $status === 403, $status === 401 && $error === 'Insufficient permissions'
                => new PermissionDeniedException($message, $status),
            $status === 401 => new AuthenticationException($message, $status),
            $status === 422 => new ValidationException($message, $status),
            $status === 429 => new RateLimitException(
                $message,
                $status,
                $reset !== null && ctype_digit($reset) ? (int) $reset : null,
            ),
            $status >= 500 => new ServerException($message, $status),
            default => new BusinessRuleException($message, $status),
        };
    }

    /**
     * @param array<array-key, mixed> $envelope
     *
     * @return array<array-key, mixed>
     */
    private function object(array $envelope): array
    {
        return is_array($envelope['data'] ?? null)
            ? $envelope['data']
            : throw new UnexpectedResponseException("A resposta da AbacatePay veio sem o campo 'data'.");
    }
}
