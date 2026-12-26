<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Testing;

use LogicException;
use OlverTech\AbacatePay\Http\Request;
use OlverTech\AbacatePay\Http\Response;
use OlverTech\AbacatePay\Http\Transport;
use Throwable;

/**
 * Transporte de teste: devolve as respostas enfileiradas e guarda as requisições, sem usar a rede.
 */
final class FakeTransport implements Transport
{
    /** @var list<Request> */
    public array $requests = [];

    /** @var list<Response|Throwable> */
    private array $queue;

    public function __construct(Response|Throwable ...$queue)
    {
        $this->queue = array_values($queue);
    }

    /**
     * Resposta de sucesso no envelope da API.
     *
     * @param array<array-key, mixed>|null $data
     * @param array<string, mixed>|null $pagination
     */
    public static function success(?array $data, ?array $pagination = null): Response
    {
        $envelope = ['data' => $data, 'success' => true, 'error' => null];

        if ($pagination !== null) {
            $envelope['pagination'] = $pagination;
        }

        return new Response(200, json_encode($envelope, JSON_THROW_ON_ERROR));
    }

    /**
     * Resposta de erro no envelope da API.
     *
     * @param array<string, string> $headers
     */
    public static function error(int $status, string $error, array $headers = []): Response
    {
        $envelope = ['data' => null, 'success' => false, 'error' => $error];

        return new Response($status, json_encode($envelope, JSON_THROW_ON_ERROR), $headers);
    }

    public function push(Response|Throwable $response): self
    {
        $this->queue[] = $response;

        return $this;
    }

    public function send(Request $request): Response
    {
        $this->requests[] = $request;
        $next = array_shift($this->queue)
            ?? throw new LogicException("Nenhuma resposta enfileirada para {$request->method} {$request->url}.");

        return $next instanceof Response ? $next : throw $next;
    }
}
