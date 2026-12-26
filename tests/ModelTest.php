<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Tests;

use DateTimeImmutable;
use OlverTech\AbacatePay\AbacatePay;
use OlverTech\AbacatePay\Enum\ChargeStatus;
use OlverTech\AbacatePay\Enum\CheckoutStatus;
use OlverTech\AbacatePay\Enum\FineType;
use OlverTech\AbacatePay\Enum\PaymentMethod;
use OlverTech\AbacatePay\Exception\InvalidInputException;
use OlverTech\AbacatePay\Exception\UnexpectedResponseException;
use OlverTech\AbacatePay\Http\Response;
use OlverTech\AbacatePay\Model\Checkout;
use OlverTech\AbacatePay\Model\Customer;
use OlverTech\AbacatePay\Model\EvidenceUpload;
use OlverTech\AbacatePay\Model\Quote;
use OlverTech\AbacatePay\Model\Subscription;
use OlverTech\AbacatePay\Model\TransparentCharge;
use OlverTech\AbacatePay\Testing\FakeTransport;
use PHPUnit\Framework\TestCase;

final class ModelTest extends TestCase
{
    public function testReadsABoleto(): void
    {
        $charge = new TransparentCharge([
            'id' => 'bole_1', 'amount' => 5000.0, 'status' => 'PENDING', 'devMode' => false,
            'barCode' => '001', 'identificationNumber' => '002', 'interest' => null,
            'fine' => ['value' => 1000, 'type' => 'FIXED'], 'expiresAt' => '2026-12-16T02:58:59.000Z',
            'metadata' => ['faturaId' => 'fatura-456'], 'campoNovo' => 1,
        ]);

        self::assertSame(5000, $charge->amount);
        self::assertSame(ChargeStatus::Pending, $charge->status);
        self::assertSame('002', $charge->identificationNumber);
        self::assertNull($charge->interest);
        self::assertSame(FineType::Fixed, $charge->fine?->type);
        self::assertEquals(new DateTimeImmutable('2026-12-16T02:58:59Z'), $charge->expiresAt);
        self::assertSame(['faturaId' => 'fatura-456'], $charge->metadata);
        self::assertSame(1, $charge->raw['campoNovo']);
    }

    public function testReadsACheckout(): void
    {
        $checkout = new Checkout([
            'id' => 'bill_1', 'status' => 'PAID', 'methods' => ['PIX', 'METODO_NOVO', 'CARD'], 'metadata' => null,
            'items' => [['id' => 'prod_1', 'quantity' => 2]], 'coupons' => ['PROMO'],
            'card' => ['maxInstallments' => 3],
        ]);

        self::assertSame(CheckoutStatus::Paid, $checkout->status);
        self::assertSame([PaymentMethod::Pix, PaymentMethod::Card], $checkout->methods);
        self::assertSame(2, $checkout->items[0]->quantity);
        self::assertSame(3, $checkout->card?->maxInstallments);
        self::assertSame([], $checkout->metadata);
    }

    public function testToleratesUnknownAndMalformedValues(): void
    {
        $subscription = new Subscription([
            'id' => 'subs_1', 'status' => 'PAUSADA', 'amount' => 10.5, 'createdAt' => 'ontem à noite',
            'updatedAt' => '',
        ]);

        self::assertNull($subscription->status);
        self::assertNull($subscription->amount);
        self::assertNull($subscription->createdAt);
        self::assertNull($subscription->updatedAt);
        self::assertSame('PAUSADA', $subscription->raw['status']);
        self::assertNull((new Customer(['id' => 'cust_1']))->address);
    }

    public function testReadsAQuote(): void
    {
        $quote = new Quote([
            'amount' => 30000, 'coupon' => null, 'amountAfterDiscount' => 27000,
            'installments' => [['installmentCount' => 1, 'total' => 27583]],
        ]);

        self::assertSame(27583, $quote->installments[0]->total);
    }

    public function testReadsThePublicMetrics(): void
    {
        $api = (new AbacatePay('abc_dev_teste', new FakeTransport(
            FakeTransport::success([
                'mrr' => ['currency' => 'BRL', 'value' => 129900],
                'totalActiveSubscriptions' => ['currency' => 'BRL', 'value' => 12],
            ]),
            FakeTransport::success(['2026-01-01' => ['mrr' => 100], '2026-01-02' => ['mrr' => 200]]),
            FakeTransport::success([
                'totalRevenue' => 300, 'totalTransactions' => 2,
                'transactionsPerDay' => ['2026-01-01' => ['amount' => 300, 'count' => 2]],
            ]),
        )))->publicMrr('mrr_teste');
        [$start, $end] = [new DateTimeImmutable('2026-01-01'), new DateTimeImmutable('2026-01-02')];

        $mrr = $api->mrr();
        self::assertSame([129900, 12], [$mrr->value, $mrr->activeSubscriptions]);
        self::assertSame(['2026-01-01' => 100, '2026-01-02' => 200], $api->mrrByDay($start, $end));
        self::assertSame(2, $api->revenue($start, $end)->days['2026-01-01']->count);
    }

    public function testUploadsEvidenceWithoutTheApiKey(): void
    {
        $transport = new FakeTransport(new Response(200), new Response(403));
        $disputes = (new AbacatePay('abc_dev_teste', $transport))->disputes;
        $upload = new EvidenceUpload([
            'id' => 'devi_1', 'contentType' => 'application/pdf', 'fileSize' => 4,
            'uploadUrl' => 'https://s3.test/a?b=c',
        ]);

        $disputes->uploadEvidence($upload, '%PDF');

        self::assertSame('PUT', $transport->requests[0]->method);
        self::assertSame(['Content-Type' => 'application/pdf'], $transport->requests[0]->headers);
        self::assertSame('%PDF', $transport->requests[0]->body);

        $this->expectException(UnexpectedResponseException::class);
        $disputes->uploadEvidence($upload, '%PDF');
    }

    public function testRefusesAnEvidenceWithTheWrongSizeOrAnInsecureUrl(): void
    {
        $transport = new FakeTransport();
        $disputes = (new AbacatePay('abc_dev_teste', $transport))->disputes;
        $reserved = ['id' => 'devi_1', 'contentType' => 'application/pdf', 'fileSize' => 4];
        $refused = 0;

        foreach ([['https://s3.test', '%PDF-1'], ['http://s3.test', '%PDF']] as [$url, $contents]) {
            try {
                $disputes->uploadEvidence(new EvidenceUpload($reserved + ['uploadUrl' => $url]), $contents);
            } catch (InvalidInputException) {
                $refused++;
            }
        }

        self::assertSame(2, $refused);
        self::assertSame([], $transport->requests);
    }
}
