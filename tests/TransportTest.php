<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Request as PsrRequest;
use GuzzleHttp\Psr7\Response as PsrResponse;
use OlverTech\AbacatePay\Exception\NetworkException;
use OlverTech\AbacatePay\Http\CurlTransport;
use OlverTech\AbacatePay\Http\Psr18Transport;
use OlverTech\AbacatePay\Http\Request;
use OlverTech\AbacatePay\Http\Response;
use OlverTech\AbacatePay\Http\Transport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Usa um servidor HTTP local, que devolve em JSON o que recebeu.
 */
final class TransportTest extends TestCase
{
    /** @var resource|null */
    private static $server;

    private static string $url;

    public static function setUpBeforeClass(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($socket);
        $address = (string) stream_socket_get_name($socket, false);
        fclose($socket);

        $null = ['file', '/dev/null', 'w'];
        $command = [PHP_BINARY, '-S', $address, __DIR__ . '/Fixtures/server.php'];
        $server = proc_open($command, [1 => $null, 2 => $null], $_);
        self::assertIsResource($server);
        self::$server = $server;
        self::$url = "http://{$address}";

        for ($attempt = 0; $attempt < 100; $attempt++) {
            $connection = @stream_socket_client("tcp://{$address}", $code, $error, 1);

            if (is_resource($connection)) {
                fclose($connection);

                return;
            }

            usleep(50_000);
        }

        self::fail('O servidor de teste não subiu.');
    }

    public static function tearDownAfterClass(): void
    {
        if (is_resource(self::$server)) {
            proc_terminate(self::$server);
            proc_close(self::$server);
        }
    }

    #[DataProvider('transports')]
    public function testSendsAJsonBody(Transport $transport): void
    {
        $headers = ['Content-Type' => 'application/json', 'Authorization' => 'Bearer abc'];
        $received = self::decode($transport->send(new Request('POST', self::$url . '/a?id=1', $headers, '{"a":1}')));

        self::assertSame('POST', $received['method']);
        self::assertSame('/a?id=1', $received['uri']);
        self::assertSame('{"a":1}', $received['body']);
        self::assertSame('application/json', $received['contentType']);
        self::assertSame('Bearer abc', $received['authorization']);
    }

    #[DataProvider('transports')]
    public function testSendsAPostWithoutBodyOrContentType(Transport $transport): void
    {
        $received = self::decode($transport->send(new Request('POST', self::$url . '/a')));

        self::assertSame(['POST', '', null], [$received['method'], $received['body'], $received['contentType']]);
    }

    #[DataProvider('transports')]
    public function testReturnsErrorsAndHeadersWithoutFollowingRedirects(Transport $transport): void
    {
        $limited = $transport->send(new Request('GET', self::$url . '/429'));

        self::assertSame(429, $limited->statusCode);
        self::assertSame('7', $limited->header('RateLimit-Reset'));
        self::assertSame(302, $transport->send(new Request('GET', self::$url . '/302'))->statusCode);
    }

    /**
     * @return iterable<string, array{Transport}>
     */
    public static function transports(): iterable
    {
        $factory = new HttpFactory();

        yield 'cURL' => [new CurlTransport(5, 5)];
        yield 'PSR-18' => [new Psr18Transport(new Client(['timeout' => 5]), $factory, $factory)];
    }

    public function testGivesUpAfterTheTimeout(): void
    {
        $this->expectException(NetworkException::class);

        (new CurlTransport(0.2))->send(new Request('GET', self::$url . '/lento'));
    }

    public function testReportsARefusedConnection(): void
    {
        $this->expectException(NetworkException::class);

        (new CurlTransport(2))->send(new Request('GET', 'http://127.0.0.1:1/'));
    }

    public function testKeepsTheKeyOutOfAPsrNetworkFailure(): void
    {
        $failed = new PsrRequest('GET', 'https://api.test/?email=a@b.c', ['Authorization' => 'Bearer chave-secreta']);
        $client = new Client(['handler' => new MockHandler([new ConnectException('falhou: a@b.c', $failed)])]);
        $factory = new HttpFactory();

        try {
            (new Psr18Transport($client, $factory, $factory))->send(new Request('GET', 'https://api.test/'));
            self::fail('Deveria lançar exceção.');
        } catch (NetworkException $exception) {
            self::assertNull($exception->getPrevious());
            self::assertStringNotContainsString('a@b.c', $exception->getMessage());
        }
    }

    public function testDecodesAPsrResponse(): void
    {
        $client = new Client(['handler' => new MockHandler([new PsrResponse(201, ['X-A' => ['1', '2']], 'ok')])]);
        $factory = new HttpFactory();
        $response = (new Psr18Transport($client, $factory, $factory))->send(new Request('GET', 'https://api.test/'));

        self::assertSame([201, 'ok', '1, 2'], [$response->statusCode, $response->body, $response->header('x-a')]);
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function decode(Response $response): array
    {
        $decoded = json_decode($response->body, true);
        self::assertIsArray($decoded);

        return $decoded;
    }
}
