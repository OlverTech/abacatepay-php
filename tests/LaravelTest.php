<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Tests;

use OlverTech\AbacatePay\AbacatePay;
use OlverTech\AbacatePay\Exception\InvalidInputException;
use OlverTech\AbacatePay\Http\Transport;
use OlverTech\AbacatePay\Laravel\AbacatePayServiceProvider;
use OlverTech\AbacatePay\Testing\FakeTransport;
use OlverTech\AbacatePay\Webhook\WebhookVerifier;
use Orchestra\Testbench\TestCase;

final class LaravelTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [AbacatePayServiceProvider::class];
    }

    public function testResolvesTheClientFromTheConfig(): void
    {
        $transport = new FakeTransport(FakeTransport::success(['id' => 'store_1']));
        config(['abacatepay.api_key' => 'abc_dev_teste', 'abacatepay.webhook_secret' => 'segredo']);
        $this->app?->instance(Transport::class, $transport);

        self::assertSame('store_1', app(AbacatePay::class)->stores->get()->id);
        self::assertSame('Bearer abc_dev_teste', $transport->requests[0]->headers['Authorization']);
        self::assertSame(app(AbacatePay::class), app(AbacatePay::class));
        self::assertSame(app(WebhookVerifier::class), app(WebhookVerifier::class));
    }

    public function testOnlyRequiresTheKeyWhenTheClientIsUsed(): void
    {
        $this->expectException(InvalidInputException::class);

        app(AbacatePay::class);
    }
}
