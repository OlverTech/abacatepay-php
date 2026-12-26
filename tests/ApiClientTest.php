<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Tests;

use Closure;
use OlverTech\AbacatePay\AbacatePay;
use OlverTech\AbacatePay\ApiClient;
use OlverTech\AbacatePay\Config;
use OlverTech\AbacatePay\Enum\PixKeyType;
use OlverTech\AbacatePay\Exception\AbacatePayException;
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
use OlverTech\AbacatePay\Http\Response;
use OlverTech\AbacatePay\Request\ChargeCustomer;
use OlverTech\AbacatePay\Request\CheckoutItem;
use OlverTech\AbacatePay\Request\CreateBoletoCharge;
use OlverTech\AbacatePay\Request\CreateCardCharge;
use OlverTech\AbacatePay\Request\CreateCheckout;
use OlverTech\AbacatePay\Request\CreatePayout;
use OlverTech\AbacatePay\Request\CreatePixCharge;
use OlverTech\AbacatePay\Request\PageQuery;
use OlverTech\AbacatePay\Request\PixKey;
use OlverTech\AbacatePay\Request\SendPix;
use OlverTech\AbacatePay\Resource\Checkouts;
use OlverTech\AbacatePay\Resource\Coupons;
use OlverTech\AbacatePay\Resource\Customers;
use OlverTech\AbacatePay\Resource\Payouts;
use OlverTech\AbacatePay\Resource\Pix;
use OlverTech\AbacatePay\Resource\Subscriptions;
use OlverTech\AbacatePay\Resource\Transparents;
use OlverTech\AbacatePay\Testing\FakeTransport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ApiClientTest extends TestCase
{
    private const string KEY = 'abc_dev_chave_secreta';

    /** @var list<int> */
    private array $waits = [];

    /**
     * @param class-string<ApiException> $exception
     */
    #[DataProvider('errors')]
    public function testMapsEachErrorToItsException(int $status, string $error, string $exception): void
    {
        $api = $this->api(new FakeTransport(FakeTransport::error($status, $error)), 0);

        try {
            (new Customers($api))->get('cust_1');
            self::fail('Deveria lançar exceção.');
        } catch (ApiException $caught) {
            self::assertSame($exception, $caught::class);
            self::assertSame($status, $caught->statusCode);
            self::assertSame($error, $caught->getMessage());
        }
    }

    /**
     * @return iterable<array{int, string, class-string<ApiException>}>
     */
    public static function errors(): iterable
    {
        yield [400, 'dueDate requires BOLETO in methods', BusinessRuleException::class];
        yield [404, 'Customer not found', BusinessRuleException::class];
        yield [401, 'Invalid or inactive API key', AuthenticationException::class];
        yield [401, 'Insufficient permissions', PermissionDeniedException::class];
        yield [403, 'Forbidden', PermissionDeniedException::class];
        yield [422, "Property 'data.amount' is missing", ValidationException::class];
        yield [429, 'Too many requests', RateLimitException::class];
        yield [500, 'Internal error', ServerException::class];
        yield [200, 'Falha com HTTP 200', BusinessRuleException::class];
    }

    public function testRecognizesNotFoundByStatusOrMessage(): void
    {
        self::assertTrue((new BusinessRuleException('Billing not found', 400))->isNotFound());
        self::assertTrue((new BusinessRuleException('Cobrança não encontrada.', 400))->isNotFound());
        self::assertTrue((new BusinessRuleException('Qualquer', 404))->isNotFound());
        self::assertFalse((new BusinessRuleException('Saldo insuficiente', 400))->isNotFound());
    }

    public function testNeverExposesTheKey(): void
    {
        $config = new Config(self::KEY);
        $transport = new FakeTransport(FakeTransport::error(400, 'Falha com ' . self::KEY));
        $client = new AbacatePay($config, $transport);

        try {
            $client->stores->get();
            self::fail('Deveria lançar exceção.');
        } catch (AbacatePayException $exception) {
            self::assertStringNotContainsString(self::KEY, (string) $exception);
            self::assertStringContainsString('[chave oculta]', $exception->getMessage());
        }

        self::assertStringNotContainsString(self::KEY, print_r($client, true));
    }

    public function testKeepsTheBodyOutOfStackTraces(): void
    {
        ini_set('zend.exception_ignore_args', '0');
        $charge = CreateCardCharge::withToken(100, 'ctok_segredo', new ChargeCustomer('Maria', '52998224725'));

        try {
            (new Transparents($this->api(new FakeTransport(FakeTransport::error(500, 'erro')))))->create($charge);
            self::fail('Deveria lançar exceção.');
        } catch (ServerException $exception) {
            foreach ($exception->getTrace() as $frame) {
                if (str_starts_with($frame['class'] ?? '', 'OlverTech\\AbacatePay\\ApiClient')) {
                    self::assertStringNotContainsString('ctok_segredo', print_r($frame['args'] ?? [], true));
                }
            }
        } finally {
            ini_restore('zend.exception_ignore_args');
        }
    }

    #[DataProvider('malformedResponses')]
    public function testRejectsAnUndocumentedResponse(Response $response): void
    {
        $this->expectException(UnexpectedResponseException::class);

        (new Customers($this->api(new FakeTransport($response))))->get('cust_1');
    }

    /**
     * @return iterable<string, array{Response}>
     */
    public static function malformedResponses(): iterable
    {
        yield 'HTML' => [new Response(200, '<html></html>')];
        yield 'vazia' => [new Response(204)];
        yield 'redirecionamento' => [new Response(302)];
        yield 'sem data' => [FakeTransport::success(null)];
        yield 'sem id' => [FakeTransport::success(['name' => 'João'])];
    }

    public function testTreatsAnHtmlGatewayErrorAsServerError(): void
    {
        $this->expectException(ServerException::class);

        (new Customers($this->api(new FakeTransport(new Response(502, '<html></html>')), 0)))->get('cust_1');
    }

    /**
     * @param Closure(ApiClient): mixed $call
     */
    #[DataProvider('repeatable')]
    public function testRepeatsOnlyCallsThatCannotDuplicateTheOperation(bool $repeats, Closure $call): void
    {
        foreach ([new NetworkException('timeout'), FakeTransport::error(500, 'erro')] as $failure) {
            $transport = new FakeTransport($failure, FakeTransport::success(['id' => 'x']));

            try {
                $call($this->api($transport));
                self::assertTrue($repeats);
            } catch (NetworkException | ServerException) {
                self::assertFalse($repeats);
            }

            self::assertCount($repeats ? 2 : 1, $transport->requests);
        }
    }

    /**
     * @return iterable<string, array{bool, Closure(ApiClient): mixed}>
     */
    public static function repeatable(): iterable
    {
        $customer = new ChargeCustomer('Maria', '52998224725');
        $items = [new CheckoutItem('prod_1')];
        $key = new PixKey('chave', PixKeyType::Random);

        yield 'leitura' => [true, static fn (ApiClient $api) => (new Customers($api))->get('cust_1')];
        yield 'checkout com externalId' => [true, static fn (ApiClient $api) => (new Checkouts($api))
            ->create(new CreateCheckout($items, externalId: 'pedido-1'))];
        yield 'checkout sem externalId' => [false, static fn (ApiClient $api) => (new Checkouts($api))
            ->create(new CreateCheckout($items))];
        yield 'Pix com externalId' => [true, static fn (ApiClient $api) => (new Transparents($api))
            ->create(new CreatePixCharge(100, externalId: 'pedido-1'))];
        yield 'Pix sem externalId' => [false, static fn (ApiClient $api) => (new Transparents($api))
            ->create(new CreatePixCharge(100))];
        yield 'boleto' => [false, static fn (ApiClient $api) => (new Transparents($api))
            ->create(new CreateBoletoCharge(300, $customer, externalId: 'pedido-1'))];
        yield 'cartão' => [false, static fn (ApiClient $api) => (new Transparents($api))
            ->create(CreateCardCharge::withSavedCard(100, 'cartao', $customer))];
        yield 'saque com externalId' => [true, static fn (ApiClient $api) => (new Payouts($api))
            ->create(new CreatePayout(350, $key, 'saque-1'))];
        yield 'saque sem externalId' => [false, static fn (ApiClient $api) => (new Payouts($api))
            ->create(new CreatePayout(350, $key))];
        yield 'envio de Pix' => [true, static fn (ApiClient $api) => (new Pix($api))
            ->send(new SendPix(100, 'envio-1', $key))];
        yield 'envio de Pix com externalId vazio' => [false, static fn (ApiClient $api) => (new Pix($api))
            ->send(new SendPix(100, '', $key))];
        yield 'reembolso' => [false, static fn (ApiClient $api) => (new Checkouts($api))->refund('bill_1')];
        yield 'alternar cupom' => [false, static fn (ApiClient $api) => (new Coupons($api))->toggle('PROMO')];
        yield 'registrar uso' => [false, static fn (ApiClient $api) => (new Subscriptions($api))
            ->recordUsage('subs_1', 'prod_1', 1)];
        yield 'excluir' => [false, static fn (ApiClient $api) => (new Customers($api))->delete('cust_1')];
    }

    public function testWaitsForTheRateLimitWindowEvenOnWrites(): void
    {
        $transport = new FakeTransport(
            FakeTransport::error(429, 'Too many requests', ['ratelimit-reset' => '4']),
            FakeTransport::success(['id' => 'tran_1']),
        );

        (new Checkouts($this->api($transport)))->refund('bill_1');

        self::assertSame([4], $this->waits);
    }

    public function testStopsAfterTheConfiguredRetriesWithGrowingWaits(): void
    {
        $error = FakeTransport::error(503, 'erro');
        $transport = new FakeTransport($error, $error, $error, $error);

        try {
            (new Customers($this->api($transport)))->get('cust_1');
            self::fail('Deveria lançar exceção.');
        } catch (ServerException) {
            self::assertCount(3, $transport->requests);
            self::assertSame([1, 2], $this->waits);
        }
    }

    public function testWalksThroughEveryPage(): void
    {
        $transport = new FakeTransport(
            FakeTransport::success([['id' => 'a'], ['id' => 'b']], ['hasMore' => true, 'next' => 'b']),
            FakeTransport::success([['id' => 'c']], ['hasMore' => false, 'next' => null, 'before' => 'c']),
        );
        $page = (new Customers($this->api($transport)))->list(new PageQuery(2, before: 'z'), name: 'Jo');

        self::assertCount(2, $page);
        $ids = [];

        foreach ($page->all() as $customer) {
            $ids[] = $customer->id;
        }

        self::assertSame(['a', 'b', 'c'], $ids);
        self::assertStringEndsWith('/customers/list?after=b&limit=2&name=Jo', $transport->requests[1]->url);
    }

    public function testStopsWhenTheCursorRepeats(): void
    {
        $page = FakeTransport::success([['id' => 'a']], ['hasMore' => true, 'next' => 'a', 'before' => null]);
        $transport = new FakeTransport($page, $page, $page);

        self::assertCount(2, iterator_to_array((new Customers($this->api($transport)))->list()->all(), false));
    }

    /**
     * @param Closure(ApiClient): mixed $call
     */
    #[DataProvider('invalidInputs')]
    public function testRejectsInvalidInputBeforeCallingTheApi(Closure $call): void
    {
        $transport = new FakeTransport();

        try {
            $call($this->api($transport));
            self::fail('Deveria lançar exceção.');
        } catch (InvalidInputException) {
            self::assertSame([], $transport->requests);
        }
    }

    /**
     * @return iterable<string, array{Closure(ApiClient): mixed}>
     */
    public static function invalidInputs(): iterable
    {
        yield 'busca sem filtro' => [static fn (ApiClient $api) => (new Checkouts($api))->get()];
        yield 'busca com filtro vazio' => [static fn (ApiClient $api) => (new Checkouts($api))->get(externalId: '')];
        yield 'exclusão sem id' => [static fn (ApiClient $api) => (new Customers($api))->delete(' ')];
        yield 'troca de plano sem produto' => [static fn (ApiClient $api) => (new Subscriptions($api))
            ->changePlan('subs_1')];
        yield 'texto que não é UTF-8' => [static fn (ApiClient $api) => (new Checkouts($api))
            ->refund('bill_1', "\xff")];
        yield 'chave vazia' => [static fn () => new Config('')];
        yield 'chave com quebra de linha' => [static fn () => new Config("abc\r\nX-Outro: 1")];
        yield 'URL sem HTTPS' => [static fn () => new Config('abc', 'http://api.exemplo.com')];
        yield 'tempo limite zero' => [static fn () => new Config('abc', timeout: 0)];
    }

    public function testKeepsAnEmptyMetadataAsObject(): void
    {
        $transport = new FakeTransport(FakeTransport::success(['id' => 'pix_char_1']));

        (new Transparents($this->api($transport)))->create(new CreatePixCharge(100, metadata: []));

        self::assertSame('{"method":"PIX","data":{"amount":100,"metadata":{}}}', $transport->requests[0]->body);
    }

    private function api(FakeTransport $transport, int $retries = 2): ApiClient
    {
        return new ApiClient(
            new Config(self::KEY, maxRetries: $retries),
            $transport,
            function (int $seconds): void {
                $this->waits[] = $seconds;
            },
        );
    }
}
