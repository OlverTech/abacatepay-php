<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Tests;

use Closure;
use DateTimeImmutable;
use OlverTech\AbacatePay\AbacatePay;
use OlverTech\AbacatePay\Enum\BillingCycle;
use OlverTech\AbacatePay\Enum\ChargeStatus;
use OlverTech\AbacatePay\Enum\CheckoutStatus;
use OlverTech\AbacatePay\Enum\CouponStatus;
use OlverTech\AbacatePay\Enum\DiscountKind;
use OlverTech\AbacatePay\Enum\DisputeStatus;
use OlverTech\AbacatePay\Enum\FineType;
use OlverTech\AbacatePay\Enum\PaymentMethod;
use OlverTech\AbacatePay\Enum\PixKeyType;
use OlverTech\AbacatePay\Enum\ProductStatus;
use OlverTech\AbacatePay\Enum\SubscriptionStatus;
use OlverTech\AbacatePay\Enum\TransactionMethod;
use OlverTech\AbacatePay\Enum\TransactionStatus;
use OlverTech\AbacatePay\Enum\UsageAction;
use OlverTech\AbacatePay\Enum\WebhookEventType;
use OlverTech\AbacatePay\Request\Address;
use OlverTech\AbacatePay\Request\CardSettings;
use OlverTech\AbacatePay\Request\ChargeCustomer;
use OlverTech\AbacatePay\Request\CheckoutItem;
use OlverTech\AbacatePay\Request\CreateBoletoCharge;
use OlverTech\AbacatePay\Request\CreateCardCharge;
use OlverTech\AbacatePay\Request\CreateCheckout;
use OlverTech\AbacatePay\Request\CreateCoupon;
use OlverTech\AbacatePay\Request\CreateCustomer;
use OlverTech\AbacatePay\Request\CreatePaymentLink;
use OlverTech\AbacatePay\Request\CreatePayout;
use OlverTech\AbacatePay\Request\CreatePixCharge;
use OlverTech\AbacatePay\Request\CreateProduct;
use OlverTech\AbacatePay\Request\CreateSubAccount;
use OlverTech\AbacatePay\Request\CreateSubscription;
use OlverTech\AbacatePay\Request\CreateWebhook;
use OlverTech\AbacatePay\Request\Fine;
use OlverTech\AbacatePay\Request\Interest;
use OlverTech\AbacatePay\Request\PageQuery;
use OlverTech\AbacatePay\Request\PixDiscount;
use OlverTech\AbacatePay\Request\PixKey;
use OlverTech\AbacatePay\Request\PlanItem;
use OlverTech\AbacatePay\Request\RetryPolicy;
use OlverTech\AbacatePay\Request\SendPix;
use OlverTech\AbacatePay\Request\Split;
use OlverTech\AbacatePay\Request\Utm;
use OlverTech\AbacatePay\Request\WithdrawFromSubAccount;
use OlverTech\AbacatePay\Testing\FakeTransport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Contrato de cada rota da v2: método, caminho, query e corpo.
 */
final class EndpointsTest extends TestCase
{
    /** Rotas do OpenAPI oficial, lido em 26/12/2026. */
    private const array DOCUMENTED = [
        'POST /customers/create', 'GET /customers/list', 'GET /customers/get', 'POST /customers/delete',
        'POST /coupons/create', 'GET /coupons/list', 'GET /coupons/get', 'POST /coupons/delete',
        'POST /coupons/toggle', 'POST /products/create', 'GET /products/list', 'GET /products/get',
        'POST /products/delete', 'POST /checkouts/create', 'GET /checkouts/get', 'POST /checkouts/refund',
        'POST /checkouts/delete', 'GET /checkouts/list', 'POST /payment-links/create', 'GET /payment-links/list',
        'GET /payment-links/get', 'POST /payment-links/refund', 'POST /payment-links/delete',
        'POST /transparents/create', 'GET /transparents/quote', 'GET /transparents/get', 'GET /transparents/check',
        'POST /transparents/simulate-payment', 'GET /transparents/list', 'POST /transparents/refund',
        'POST /payouts/create', 'GET /payouts/get', 'GET /payouts/list', 'POST /pix/send', 'GET /pix/get',
        'GET /pix/list', 'POST /sub-accounts/create', 'GET /sub-accounts/get', 'GET /sub-accounts/list',
        'POST /sub-accounts/withdraw', 'GET /bank-statement/list', 'POST /subscriptions/create',
        'GET /subscriptions/list', 'GET /subscriptions/get', 'GET /subscriptions/checkouts/get',
        'GET /subscriptions/checkouts/list', 'POST /subscriptions/checkouts/delete', 'POST /subscriptions/cancel',
        'POST /subscriptions/change-plan', 'POST /subscriptions/record-usage', 'POST /customer-portal/create',
        'GET /stores/get', 'GET /stores/list', 'GET /public-mrr/merchant-info', 'GET /public-mrr/mrr',
        'GET /public-mrr/mrr-by-day', 'GET /public-mrr/revenue', 'POST /webhooks/create', 'GET /webhooks/list',
        'GET /webhooks/get', 'POST /webhooks/delete', 'GET /disputes/list', 'GET /disputes/get',
        'POST /disputes/evidence', 'POST /disputes/evidence/confirm', 'GET /disputes/evidence/list',
    ];

    /**
     * @param Closure(AbacatePay): mixed $call
     * @param array<string, mixed>|null $body
     */
    #[DataProvider('calls')]
    public function testSendsTheDocumentedRequest(string $route, string $query, ?array $body, Closure $call): void
    {
        $transport = new FakeTransport(FakeTransport::success(['id' => 'x']));

        $call(new AbacatePay('abc_dev_teste', $transport));

        self::assertCount(1, $transport->requests);
        $request = $transport->requests[0];
        [$method, $path] = explode(' ', $route);
        $url = 'https://api.abacatepay.com/v2' . $path . ($query === '' ? '' : "?{$query}");

        self::assertSame($method, $request->method);
        self::assertSame($url, $request->url);
        self::assertSame($body, $request->body === '' ? null : json_decode($request->body, true));
        self::assertSame($body !== null, isset($request->headers['Content-Type']));
        self::assertSame(
            str_starts_with($path, '/public-mrr/') ? 'Bearer mrr_teste' : 'Bearer abc_dev_teste',
            $request->headers['Authorization'],
        );
    }

    public function testCoversEveryDocumentedRoute(): void
    {
        $covered = array_values(array_unique(array_column(self::calls(), 0)));

        self::assertEqualsCanonicalizing(self::DOCUMENTED, $covered);
    }

    /**
     * @return list<array{string, string, array<string, mixed>|null, Closure(AbacatePay): mixed}>
     */
    public static function calls(): array
    {
        return [
            ...self::catalog(),
            ...self::checkouts(),
            ...self::transparents(),
            ...self::subscriptions(),
            ...self::money(),
            ...self::account(),
        ];
    }

    /**
     * @return list<array{string, string, array<string, mixed>|null, Closure(AbacatePay): mixed}>
     */
    private static function catalog(): array
    {
        $address = [
            'zipCode' => '01310100', 'street' => 'Avenida Paulista', 'number' => '1000',
            'neighborhood' => 'Bela Vista', 'city' => 'São Paulo', 'state' => 'SP',
        ];
        $page = new PageQuery(20, 'cust_1', null, self::day('2026-01-01'), self::day('2026-01-31'));

        return [
            ['POST /customers/create', '', ['email' => 'joao@exemplo.com'],
                static fn (AbacatePay $api) => $api->customers->create(new CreateCustomer('joao@exemplo.com'))],
            ['POST /customers/create', '',
                ['email' => 'joao@exemplo.com', 'name' => 'João', 'address' => $address, 'metadata' => ['a' => 'b']],
                static fn (AbacatePay $api) => $api->customers->create(new CreateCustomer(
                    'joao@exemplo.com',
                    'João',
                    address: new Address('01310100', 'Avenida Paulista', '1000', 'Bela Vista', 'São Paulo', 'SP'),
                    metadata: ['a' => 'b'],
                ))],
            ['GET /customers/list', 'limit=20&after=cust_1&startDate=2026-01-01&endDate=2026-01-31&name=Jo%C3%A3o',
                null,
                static fn (AbacatePay $api) => $api->customers->list($page, name: 'João')],
            ['GET /customers/get', 'email=joao%40exemplo.com', null,
                static fn (AbacatePay $api) => $api->customers->get(email: 'joao@exemplo.com')],
            ['POST /customers/delete', 'id=cust_1', null,
                static fn (AbacatePay $api) => $api->customers->delete('cust_1')],
            ['POST /coupons/create', '',
                [
                    'code' => 'NATAL20', 'discountKind' => 'FIXED', 'discount' => 2000, 'maxRedeems' => 50,
                    'startsAt' => '2026-12-01T00:00:00-03:00',
                ],
                static fn (AbacatePay $api) => $api->coupons->create(new CreateCoupon(
                    'NATAL20',
                    DiscountKind::Fixed,
                    2000,
                    50,
                    startsAt: self::day('2026-12-01'),
                ))],
            ['GET /coupons/list', 'status=DISABLED', null,
                static fn (AbacatePay $api) => $api->coupons->list(status: CouponStatus::Disabled)],
            ['GET /coupons/get', 'id=NATAL20', null, static fn (AbacatePay $api) => $api->coupons->get('NATAL20')],
            ['POST /coupons/delete', 'id=NATAL20', null,
                static fn (AbacatePay $api) => $api->coupons->delete('NATAL20')],
            ['POST /coupons/toggle', '', ['id' => 'NATAL20'],
                static fn (AbacatePay $api) => $api->coupons->toggle('NATAL20')],
            ['POST /products/create', '',
                [
                    'externalId' => 'plano-mensal', 'name' => 'Plano Mensal', 'price' => 4990, 'cycle' => 'MONTHLY',
                    'trialDays' => 7, 'currency' => 'BRL',
                ],
                static fn (AbacatePay $api) => $api->products->create(new CreateProduct(
                    'plano-mensal',
                    'Plano Mensal',
                    4990,
                    cycle: BillingCycle::Monthly,
                    trialDays: 7,
                ))],
            ['GET /products/list', 'status=ACTIVE', null,
                static fn (AbacatePay $api) => $api->products->list(status: ProductStatus::Active)],
            ['GET /products/get', 'externalId=plano-mensal', null,
                static fn (AbacatePay $api) => $api->products->get(externalId: 'plano-mensal')],
            ['POST /products/delete', 'id=prod_1', null,
                static fn (AbacatePay $api) => $api->products->delete('prod_1')],
        ];
    }

    /**
     * @return list<array{string, string, array<string, mixed>|null, Closure(AbacatePay): mixed}>
     */
    private static function checkouts(): array
    {
        $items = [new CheckoutItem('prod_1', 2)];
        $sent = [['id' => 'prod_1', 'quantity' => 2]];

        return [
            ['POST /checkouts/create', '',
                [
                    'items' => $sent, 'methods' => ['PIX', 'BOLETO', 'CARD'], 'customerId' => 'cust_1',
                    'externalId' => 'pedido-1', 'coupons' => ['PROMO10'], 'dueDate' => '2026-12-15',
                    'interest' => ['value' => 100], 'fine' => ['value' => 200, 'type' => 'PERCENTAGE'],
                    'card' => ['maxInstallments' => 3, 'passFeesToCustomer' => true],
                    'pix' => ['discount' => ['kind' => 'PERCENTAGE', 'value' => 500, 'stackWithCoupons' => false]],
                    'metadata' => ['origem' => 'app'],
                ],
                static fn (AbacatePay $api) => $api->checkouts->create(new CreateCheckout(
                    $items,
                    [PaymentMethod::Pix, PaymentMethod::Boleto, PaymentMethod::Card],
                    customerId: 'cust_1',
                    externalId: 'pedido-1',
                    coupons: ['PROMO10'],
                    dueDate: self::day('2026-12-15'),
                    interest: new Interest(100),
                    fine: new Fine(200, FineType::Percentage),
                    card: new CardSettings(3, true),
                    pixDiscount: new PixDiscount(DiscountKind::Percentage, 500, false),
                    metadata: ['origem' => 'app'],
                ))],
            ['GET /checkouts/get', 'externalId=pedido-1&method=PIX', null,
                static fn (AbacatePay $api) => $api->checkouts->get(
                    externalId: 'pedido-1',
                    method: PaymentMethod::Pix,
                )],
            ['GET /checkouts/list', 'limit=20&status=PAID', null,
                static fn (AbacatePay $api) => $api->checkouts->list(new PageQuery(20), status: CheckoutStatus::Paid)],
            ['POST /checkouts/refund', '', ['id' => 'bill_1', 'reason' => 'Desistência'],
                static fn (AbacatePay $api) => $api->checkouts->refund('bill_1', 'Desistência')],
            ['POST /checkouts/delete', 'id=bill_1', null,
                static fn (AbacatePay $api) => $api->checkouts->delete('bill_1')],
            ['POST /payment-links/create', '', ['items' => $sent, 'externalId' => 'link-1'],
                static fn (AbacatePay $api) => $api->paymentLinks->create(
                    new CreatePaymentLink($items, externalId: 'link-1'),
                )],
            ['GET /payment-links/get', 'id=bill_1', null,
                static fn (AbacatePay $api) => $api->paymentLinks->get('bill_1')],
            ['GET /payment-links/list', 'status=ACTIVE', null,
                static fn (AbacatePay $api) => $api->paymentLinks->list(status: CheckoutStatus::Active)],
            ['POST /payment-links/refund', '', ['id' => 'pix_char_1'],
                static fn (AbacatePay $api) => $api->paymentLinks->refund('pix_char_1')],
            ['POST /payment-links/delete', 'id=bill_1', null,
                static fn (AbacatePay $api) => $api->paymentLinks->delete('bill_1')],
        ];
    }

    /**
     * @return list<array{string, string, array<string, mixed>|null, Closure(AbacatePay): mixed}>
     */
    private static function transparents(): array
    {
        $customer = new ChargeCustomer('Maria Silva', '529.982.247-25', 'maria@exemplo.com', '(11) 99999-9999');
        $payer = [
            'name' => 'Maria Silva', 'taxId' => '529.982.247-25', 'email' => 'maria@exemplo.com',
            'cellphone' => '(11) 99999-9999',
        ];

        return [
            ['POST /transparents/create', '',
                ['method' => 'PIX', 'data' => [
                    'amount' => 10000, 'customer' => $payer, 'externalId' => 'pedido-1', 'expiresIn' => 3600,
                    'ensureSameTaxId' => true, 'splits' => [['subAccountId' => 'sacc_1', 'amount' => 7000]],
                    'utm' => ['source' => 'newsletter'],
                ]],
                static fn (AbacatePay $api) => $api->transparents->create(new CreatePixCharge(
                    10000,
                    $customer,
                    'pedido-1',
                    expiresIn: 3600,
                    ensureSameTaxId: true,
                    splits: [new Split('sacc_1', 7000)],
                    utm: new Utm('newsletter'),
                ))],
            ['POST /transparents/create', '',
                ['method' => 'BOLETO', 'data' => [
                    'amount' => 5000, 'customer' => $payer, 'dueDate' => '2026-12-15',
                    'fine' => ['value' => 1000, 'type' => 'FIXED'],
                ]],
                static fn (AbacatePay $api) => $api->transparents->create(new CreateBoletoCharge(
                    5000,
                    $customer,
                    self::day('2026-12-15'),
                    fine: new Fine(1000, FineType::Fixed),
                ))],
            ['POST /transparents/create', '',
                ['method' => 'CARD', 'data' => [
                    'amount' => 30000, 'customer' => $payer, 'token' => 'ctok_1', 'installmentCount' => 3,
                ]],
                static fn (AbacatePay $api) => $api->transparents->create(
                    CreateCardCharge::withToken(30000, 'ctok_1', $customer, 3),
                )],
            ['POST /transparents/create', '',
                ['method' => 'CARD', 'data' => [
                    'amount' => 4700, 'customer' => $payer, 'cardToken' => 'dev_card_4242',
                    'metadata' => ['pedidoId' => '123'],
                ]],
                static fn (AbacatePay $api) => $api->transparents->create(
                    CreateCardCharge::withSavedCard(4700, 'dev_card_4242', $customer, metadata: ['pedidoId' => '123']),
                )],
            ['GET /transparents/quote', 'amount=30000&coupon=BEMVINDO10&passFeesToCustomer=true', null,
                static fn (AbacatePay $api) => $api->transparents->quote(30000, 'BEMVINDO10', true)],
            ['GET /transparents/get', 'id=card_1', null,
                static fn (AbacatePay $api) => $api->transparents->get('card_1')],
            ['GET /transparents/check', 'id=pix_char_1', null,
                static fn (AbacatePay $api) => $api->transparents->check('pix_char_1')],
            ['GET /transparents/list', 'status=PAID&method=PIX_QRCODE', null,
                static fn (AbacatePay $api) => $api->transparents->list(
                    status: ChargeStatus::Paid,
                    method: TransactionMethod::PixQrcode,
                )],
            ['POST /transparents/simulate-payment', 'id=pix_char_1', null,
                static fn (AbacatePay $api) => $api->transparents->simulatePayment('pix_char_1')],
            ['POST /transparents/refund', '', ['id' => 'pix_char_1'],
                static fn (AbacatePay $api) => $api->transparents->refund('pix_char_1')],
        ];
    }

    /**
     * @return list<array{string, string, array<string, mixed>|null, Closure(AbacatePay): mixed}>
     */
    private static function subscriptions(): array
    {
        return [
            ['POST /subscriptions/create', '',
                [
                    'items' => [['id' => 'prod_1', 'quantity' => 1]], 'methods' => ['CARD'],
                    'externalId' => 'assinatura-1', 'retryPolicy' => ['maxRetry' => 3, 'retryEvery' => 2],
                ],
                static fn (AbacatePay $api) => $api->subscriptions->create(new CreateSubscription(
                    [new CheckoutItem('prod_1')],
                    [PaymentMethod::Card],
                    externalId: 'assinatura-1',
                    retryPolicy: new RetryPolicy(3, 2),
                ))],
            ['GET /subscriptions/get', 'customerId=cust_1', null,
                static fn (AbacatePay $api) => $api->subscriptions->get(customerId: 'cust_1')],
            ['GET /subscriptions/list', 'status=ACTIVE&checkoutId=bill_1', null,
                static fn (AbacatePay $api) => $api->subscriptions->list(
                    status: SubscriptionStatus::Active,
                    checkoutId: 'bill_1',
                )],
            ['POST /subscriptions/cancel', '', ['id' => 'subs_1'],
                static fn (AbacatePay $api) => $api->subscriptions->cancel('subs_1')],
            ['POST /subscriptions/change-plan', '',
                ['id' => 'subs_1', 'items' => [['productId' => 'prod_pro', 'quantity' => 1]]],
                static fn (AbacatePay $api) => $api->subscriptions->changePlan('subs_1', new PlanItem('prod_pro'))],
            ['POST /subscriptions/record-usage', '',
                ['id' => 'subs_1', 'productId' => 'prod_sms', 'units' => 10, 'action' => 'subtract'],
                static fn (AbacatePay $api) => $api->subscriptions->recordUsage(
                    'subs_1',
                    'prod_sms',
                    10,
                    UsageAction::Subtract,
                )],
            ['GET /subscriptions/checkouts/get', 'id=bill_1', null,
                static fn (AbacatePay $api) => $api->subscriptions->getCheckout('bill_1')],
            ['GET /subscriptions/checkouts/list', 'limit=20&status=PENDING', null,
                static fn (AbacatePay $api) => $api->subscriptions->listCheckouts(
                    new PageQuery(20),
                    status: CheckoutStatus::Pending,
                )],
            ['POST /subscriptions/checkouts/delete', 'id=bill_1', null,
                static fn (AbacatePay $api) => $api->subscriptions->deleteCheckout('bill_1')],
            ['POST /customer-portal/create', '', ['customerId' => 'cust_1', 'checkoutId' => 'bill_1'],
                static fn (AbacatePay $api) => $api->customerPortal->create('cust_1', 'bill_1')],
        ];
    }

    /**
     * @return list<array{string, string, array<string, mixed>|null, Closure(AbacatePay): mixed}>
     */
    private static function money(): array
    {
        return [
            ['POST /payouts/create', '',
                ['amount' => 10000, 'pix' => ['key' => '12345678000190', 'type' => 'CNPJ'], 'externalId' => 'saque-1'],
                static fn (AbacatePay $api) => $api->payouts->create(
                    new CreatePayout(10000, new PixKey('12345678000190', PixKeyType::Cnpj), 'saque-1'),
                )],
            ['GET /payouts/get', 'externalId=saque-1', null,
                static fn (AbacatePay $api) => $api->payouts->get(externalId: 'saque-1')],
            ['GET /payouts/list', '', null, static fn (AbacatePay $api) => $api->payouts->list()],
            ['POST /pix/send', '',
                [
                    'amount' => 10000, 'externalId' => 'fornecedor-42',
                    'pix' => ['key' => 'contato@fornecedor.com', 'type' => 'EMAIL'], 'description' => 'NF 1234',
                ],
                static fn (AbacatePay $api) => $api->pix->send(new SendPix(
                    10000,
                    'fornecedor-42',
                    new PixKey('contato@fornecedor.com', PixKeyType::Email),
                    'NF 1234',
                ))],
            ['GET /pix/get', 'id=tran_1', null, static fn (AbacatePay $api) => $api->pix->get('tran_1')],
            ['GET /pix/list', 'limit=10&id=tran_1', null,
                static fn (AbacatePay $api) => $api->pix->list(new PageQuery(10), 'tran_1')],
            ['POST /sub-accounts/create', '',
                ['name' => 'João', 'taxId' => '11144477735', 'externalId' => 'vendedor-42'],
                static fn (AbacatePay $api) => $api->subAccounts->create(
                    new CreateSubAccount('João', '11144477735', 'vendedor-42'),
                )],
            ['GET /sub-accounts/get', 'id=sacc_1', null,
                static fn (AbacatePay $api) => $api->subAccounts->get('sacc_1')],
            ['GET /sub-accounts/list', 'taxId=11144477735', null,
                static fn (AbacatePay $api) => $api->subAccounts->list(taxId: '11144477735')],
            ['POST /sub-accounts/withdraw', '', ['id' => 'sacc_1', 'amount' => 7000, 'externalId' => 'repasse-1'],
                static fn (AbacatePay $api) => $api->subAccounts->withdraw(
                    new WithdrawFromSubAccount('sacc_1', 7000, 'repasse-1'),
                )],
            ['GET /bank-statement/list', 'status=COMPLETE&method=PIX&kind=DEPOSIT', null,
                static fn (AbacatePay $api) => $api->bankStatement->list(
                    status: TransactionStatus::Complete,
                    method: TransactionMethod::Pix,
                    kind: 'DEPOSIT',
                )],
        ];
    }

    /**
     * @return list<array{string, string, array<string, mixed>|null, Closure(AbacatePay): mixed}>
     */
    private static function account(): array
    {
        $secret = str_repeat('s', 32);
        $period = 'startDate=2026-01-01&endDate=2026-01-31';

        return [
            ['GET /stores/get', '', null, static fn (AbacatePay $api) => $api->stores->get()],
            ['GET /stores/list', 'name=Loja', null, static fn (AbacatePay $api) => $api->stores->list(name: 'Loja')],
            ['GET /public-mrr/merchant-info', '', null,
                static fn (AbacatePay $api) => $api->publicMrr('mrr_teste')->merchantInfo()],
            ['GET /public-mrr/mrr', '', null, static fn (AbacatePay $api) => $api->publicMrr('mrr_teste')->mrr()],
            ['GET /public-mrr/mrr-by-day', $period, null,
                static fn (AbacatePay $api) => $api->publicMrr('mrr_teste')
                    ->mrrByDay(self::day('2026-01-01'), self::day('2026-01-31'))],
            ['GET /public-mrr/revenue', $period, null,
                static fn (AbacatePay $api) => $api->publicMrr('mrr_teste')
                    ->revenue(self::day('2026-01-01'), self::day('2026-01-31'))],
            ['POST /webhooks/create', '',
                [
                    'name' => 'Loja', 'endpoint' => 'https://meusite.com/webhooks', 'secret' => $secret,
                    'events' => ['checkout.completed', 'subscription.payment_failed'],
                ],
                static fn (AbacatePay $api) => $api->webhooks->create(new CreateWebhook(
                    'Loja',
                    'https://meusite.com/webhooks',
                    $secret,
                    [WebhookEventType::CheckoutCompleted, WebhookEventType::SubscriptionPaymentFailed],
                ))],
            ['GET /webhooks/list', 'search=Loja', null,
                static fn (AbacatePay $api) => $api->webhooks->list(search: 'Loja')],
            ['GET /webhooks/get', 'id=webh_1', null, static fn (AbacatePay $api) => $api->webhooks->get('webh_1')],
            ['POST /webhooks/delete', 'id=webh_1', null,
                static fn (AbacatePay $api) => $api->webhooks->delete('webh_1')],
            ['GET /disputes/list', 'status=PENDING&paymentMethodKind=PIX', null,
                static fn (AbacatePay $api) => $api->disputes->list(
                    status: DisputeStatus::Pending,
                    paymentMethodKind: TransactionMethod::Pix,
                )],
            ['GET /disputes/get', 'id=dsp_1', null, static fn (AbacatePay $api) => $api->disputes->get('dsp_1')],
            ['POST /disputes/evidence', '',
                [
                    'disputeId' => 'dsp_1', 'fileName' => 'nota.pdf', 'contentType' => 'application/pdf',
                    'fileSize' => 4,
                ],
                static fn (AbacatePay $api) => $api->disputes->requestEvidenceUpload(
                    'dsp_1',
                    'nota.pdf',
                    'application/pdf',
                    4,
                )],
            ['POST /disputes/evidence/confirm', '', ['id' => 'devi_1'],
                static fn (AbacatePay $api) => $api->disputes->confirmEvidence('devi_1')],
            ['GET /disputes/evidence/list', 'disputeId=dsp_1', null,
                static fn (AbacatePay $api) => $api->disputes->listEvidence('dsp_1')],
        ];
    }

    private static function day(string $day): DateTimeImmutable
    {
        return new DateTimeImmutable("{$day}T00:00:00-03:00");
    }
}
