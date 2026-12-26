<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Tests;

use OlverTech\AbacatePay\Enum\CancelPolicy;
use OlverTech\AbacatePay\Enum\PlanChangeStatus;
use OlverTech\AbacatePay\Enum\TransactionStatus;
use OlverTech\AbacatePay\Enum\WebhookEventType;
use OlverTech\AbacatePay\Exception\InvalidInputException;
use OlverTech\AbacatePay\Exception\UnexpectedResponseException;
use OlverTech\AbacatePay\Exception\WebhookVerificationException;
use OlverTech\AbacatePay\Webhook\CheckoutEvent;
use OlverTech\AbacatePay\Webhook\PixKeyEvent;
use OlverTech\AbacatePay\Webhook\SubscriptionEvent;
use OlverTech\AbacatePay\Webhook\TransactionEvent;
use OlverTech\AbacatePay\Webhook\TransparentEvent;
use OlverTech\AbacatePay\Webhook\WebhookEvent;
use OlverTech\AbacatePay\Webhook\WebhookVerifier;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WebhookTest extends TestCase
{
    private const string SECRET = 'segredo-de-teste-com-32-caracteres';

    public function testUsesThePublishedPublicKey(): void
    {
        // Calculado fora do PHP: openssl dgst -sha256 -hmac "$CHAVE" -binary | base64
        self::assertSame(
            'BGjyTMHgHR7Wqu58VARezF3R/2xf410MHMzZ5vhiE0s=',
            self::sign('{"id":"log_1"}'),
        );
    }

    #[DataProvider('forgeries')]
    public function testRefusesAForgedDelivery(string $body, ?string $signature, ?string $secret): void
    {
        $this->expectException(WebhookVerificationException::class);

        (new WebhookVerifier(self::SECRET))->verify($body, $signature, $secret);
    }

    /**
     * @return iterable<string, array{string, string|null, string|null}>
     */
    public static function forgeries(): iterable
    {
        $body = '{"id":"log_1","event":"checkout.completed","data":{}}';

        yield 'sem secret, com assinatura válida' => [$body, self::sign($body), null];
        yield 'secret errado, com assinatura válida' => [$body, self::sign($body), 'outro'];
        yield 'sem assinatura' => [$body, null, self::SECRET];
        yield 'assinatura de outro corpo' => [$body, self::sign('{}'), self::SECRET];
        yield 'corpo reserializado' => [str_replace(':', ': ', $body), self::sign($body), self::SECRET];
    }

    public function testRequiresASecret(): void
    {
        $this->expectException(InvalidInputException::class);

        new WebhookVerifier('');
    }

    public function testHidesTheSecretFromDumps(): void
    {
        self::assertStringNotContainsString(self::SECRET, print_r(new WebhookVerifier(self::SECRET), true));
    }

    public function testReadsACheckoutPayment(): void
    {
        $event = $this->receive('checkout.completed', [
            'checkout' => ['id' => 'bill_1', 'amount' => 10000, 'isUpSell' => false, 'platformFee' => 80],
            'customer' => ['id' => '', 'name' => null, 'email' => null, 'taxId' => null],
            'payerInformation' => [
                'method' => 'PIX',
                'PIX' => ['name' => 'Maria', 'taxId' => '529.***.247-**', 'isSameAsCustomer' => true],
            ],
        ]);

        self::assertInstanceOf(CheckoutEvent::class, $event);
        self::assertSame(WebhookEventType::CheckoutCompleted, $event->type);
        self::assertSame(['log_1', 2, true], [$event->id, $event->apiVersion, $event->devMode]);
        self::assertSame(80, $event->checkout->platformFee);
        self::assertSame('', $event->customer?->id);
        self::assertSame('Maria', $event->payerInformation?->payer?->name);
    }

    public function testReadsATransparentRefund(): void
    {
        $event = $this->receive('transparent.refunded', [
            'transparent' => ['id' => 'card_1', 'status' => 'REFUNDED'],
            'payerInformation' => ['method' => 'CARD', 'CARD' => ['number' => '4242', 'brand' => 'VISA']],
            'reason' => 'Refund completed',
        ]);

        self::assertInstanceOf(TransparentEvent::class, $event);
        self::assertSame('4242', $event->payerInformation?->card?->number);
        self::assertSame('Refund completed', $event->reason);
    }

    public function testReadsSubscriptionEvents(): void
    {
        $failed = $this->receive('subscription.payment_failed', [
            'subscription' => ['id' => 'subs_1'], 'payment' => ['id' => 'card_1', 'amount' => 2990],
            'installmentNumber' => 2, 'retryNumber' => 1,
        ]);
        $changed = $this->receive('subscription.plan_changed', [
            'subscription' => ['id' => 'subs_1'], 'status' => 'PENDING', 'newAmount' => 4990,
            'items' => [['productId' => 'prod_pro', 'quantity' => 1, 'newAmount' => 4990]],
        ]);
        $cancelled = $this->receive('subscription.cancelled', [
            'subscription' => ['id' => 'subs_1', 'cancelPolicy' => 'NEXT_CYCLE'],
        ]);

        self::assertInstanceOf(SubscriptionEvent::class, $failed);
        self::assertSame([2990, 2, 1], [$failed->payment?->amount, $failed->installmentNumber, $failed->retryNumber]);
        self::assertInstanceOf(SubscriptionEvent::class, $changed);
        self::assertSame(PlanChangeStatus::Pending, $changed->status);
        self::assertSame('prod_pro', $changed->items[0]->productId);
        self::assertInstanceOf(SubscriptionEvent::class, $cancelled);
        self::assertSame(CancelPolicy::NextCycle, $cancelled->subscription->cancelPolicy);
    }

    public function testReadsPayoutsTransfersAndPixKeys(): void
    {
        $payout = $this->receive('payout.failed', ['withdraw' => ['id' => 'tran_1', 'status' => 'FAILED']]);
        $transfer = $this->receive('transfer.completed', ['transfer' => ['id' => 'tran_2', 'externalId' => 'nf-1']]);
        $pixKey = $this->receive('pix_key.received', [
            'pixKey' => ['id' => 'tran_3', 'amount' => 100, 'fee' => 80],
            'payer' => ['name' => 'Maria', 'bank' => ['ispb' => '18236120', 'name' => 'NU']],
        ]);

        self::assertInstanceOf(TransactionEvent::class, $payout);
        self::assertSame(TransactionStatus::Failed, $payout->transaction->status);
        self::assertInstanceOf(TransactionEvent::class, $transfer);
        self::assertSame('nf-1', $transfer->transaction->externalId);
        self::assertInstanceOf(PixKeyEvent::class, $pixKey);
        self::assertSame('18236120', $pixKey->payer?->bank?->ispb);
    }

    public function testKeepsAnUnknownEventReadable(): void
    {
        $event = $this->receive('checkout.novidade', ['algo' => 1]);

        self::assertSame(WebhookEvent::class, $event::class);
        self::assertNull($event->type);
        self::assertSame('checkout.novidade', $event->name);
        self::assertSame(['algo' => 1], $event->data);
    }

    #[DataProvider('malformedBodies')]
    public function testReportsAMalformedBody(string $body): void
    {
        $this->expectException(UnexpectedResponseException::class);

        (new WebhookVerifier(self::SECRET))->verify($body, self::sign($body), self::SECRET);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedBodies(): iterable
    {
        yield 'não é JSON' => ['oi'];
        yield 'sem evento' => ['{"id":"log_1"}'];
        yield 'sem o objeto do evento' => ['{"id":"log_1","event":"checkout.completed","data":{}}'];
    }

    /**
     * @param array<string, mixed> $data
     */
    private function receive(string $name, array $data): WebhookEvent
    {
        $body = json_encode(
            ['id' => 'log_1', 'event' => $name, 'apiVersion' => 2, 'devMode' => true, 'data' => $data],
            JSON_THROW_ON_ERROR,
        );

        return (new WebhookVerifier(self::SECRET))->verify($body, self::sign($body), self::SECRET);
    }

    private static function sign(string $body): string
    {
        return base64_encode(hash_hmac('sha256', $body, WebhookVerifier::PUBLIC_KEY, true));
    }
}
