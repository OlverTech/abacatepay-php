<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Http;

use OlverTech\AbacatePay\Exception\NetworkException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * Adaptador para qualquer cliente PSR-18. Tempo limite e redirecionamento são configurados no próprio cliente.
 */
final readonly class Psr18Transport implements Transport
{
    public function __construct(
        private ClientInterface $client,
        private RequestFactoryInterface $requests,
        private StreamFactoryInterface $streams,
    ) {
    }

    public function send(Request $request): Response
    {
        $message = $this->requests->createRequest($request->method, $request->url);

        foreach ($request->headers as $name => $value) {
            $message = $message->withHeader($name, $value);
        }

        if ($request->body !== '') {
            $message = $message->withBody($this->streams->createStream($request->body));
        }

        try {
            $response = $this->client->sendRequest($message);
        } catch (ClientExceptionInterface $exception) {
            // A exceção original carrega a requisição, com a chave da API: não vai como `previous`.
            throw new NetworkException(
                sprintf('Falha de rede ao chamar a AbacatePay (%s).', $exception::class),
                (int) $exception->getCode(),
            );
        }

        $headers = array_map(static fn (array $values): string => implode(', ', $values), $response->getHeaders());

        /** @var array<string, string> $headers */
        return new Response($response->getStatusCode(), (string) $response->getBody(), $headers);
    }
}
