<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Http;

use CurlHandle;
use OlverTech\AbacatePay\Exception\NetworkException;

/**
 * Transporte padrão, com a extensão cURL.
 */
final readonly class CurlTransport implements Transport
{
    /**
     * @param float $timeout limite da requisição inteira, em segundos
     * @param float $connectTimeout limite só da conexão, em segundos
     */
    public function __construct(private float $timeout = 30.0, private float $connectTimeout = 10.0)
    {
    }

    public function send(Request $request): Response
    {
        $handle = curl_init();
        $headers = [];

        curl_setopt_array($handle, $this->options($request));
        curl_setopt(
            $handle,
            CURLOPT_HEADERFUNCTION,
            static function (CurlHandle $handle, string $line) use (&$headers): int {
                $header = explode(':', $line, 2);

                if (isset($header[1])) {
                    $headers[trim($header[0])] = trim($header[1]);
                }

                return strlen($line);
            },
        );

        $body = curl_exec($handle);

        if (! is_string($body)) {
            throw new NetworkException(
                sprintf('Falha de rede ao chamar a AbacatePay: %s', curl_strerror(curl_errno($handle)) ?? 'erro cURL'),
                curl_errno($handle),
            );
        }

        return new Response(curl_getinfo($handle, CURLINFO_RESPONSE_CODE), $body, $headers);
    }

    /**
     * @return array<int, mixed>
     */
    private function options(Request $request): array
    {
        $headers = array_map(
            static fn (string $name, string $value): string => "{$name}: {$value}",
            array_keys($request->headers),
            $request->headers,
        );

        // Sem isto, o cURL manda "application/x-www-form-urlencoded" num POST sem corpo.
        if (! isset($request->headers['Content-Type'])) {
            $headers[] = 'Content-Type:';
        }

        $options = [
            CURLOPT_URL => $request->url,
            CURLOPT_CUSTOMREQUEST => $request->method,
            CURLOPT_HTTPHEADER => [...$headers, 'Expect:'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_NOSIGNAL => true,
            CURLOPT_TIMEOUT_MS => (int) ($this->timeout * 1000),
            CURLOPT_CONNECTTIMEOUT_MS => (int) ($this->connectTimeout * 1000),
        ];

        if ($request->method !== 'GET') {
            $options[CURLOPT_POSTFIELDS] = $request->body;
        }

        return $options;
    }
}
