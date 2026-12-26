<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay;

use OlverTech\AbacatePay\Http\CurlTransport;
use OlverTech\AbacatePay\Http\Transport;
use OlverTech\AbacatePay\Resource\BankStatement;
use OlverTech\AbacatePay\Resource\Checkouts;
use OlverTech\AbacatePay\Resource\Coupons;
use OlverTech\AbacatePay\Resource\CustomerPortal;
use OlverTech\AbacatePay\Resource\Customers;
use OlverTech\AbacatePay\Resource\Disputes;
use OlverTech\AbacatePay\Resource\PaymentLinks;
use OlverTech\AbacatePay\Resource\Payouts;
use OlverTech\AbacatePay\Resource\Pix;
use OlverTech\AbacatePay\Resource\Products;
use OlverTech\AbacatePay\Resource\PublicMrr;
use OlverTech\AbacatePay\Resource\Stores;
use OlverTech\AbacatePay\Resource\SubAccounts;
use OlverTech\AbacatePay\Resource\Subscriptions;
use OlverTech\AbacatePay\Resource\Transparents;
use OlverTech\AbacatePay\Resource\Webhooks;
use SensitiveParameter;

/**
 * Cliente da API v2 da AbacatePay.
 */
final readonly class AbacatePay
{
    public Customers $customers;

    public Products $products;

    public Coupons $coupons;

    public Checkouts $checkouts;

    public PaymentLinks $paymentLinks;

    public Transparents $transparents;

    public Subscriptions $subscriptions;

    public CustomerPortal $customerPortal;

    public Payouts $payouts;

    public Pix $pix;

    public SubAccounts $subAccounts;

    public BankStatement $bankStatement;

    public Stores $stores;

    public Webhooks $webhooks;

    public Disputes $disputes;

    private ApiClient $api;

    /**
     * @param Config|string $config a chave da API ou a configuração completa
     */
    public function __construct(#[SensitiveParameter] Config|string $config, ?Transport $transport = null)
    {
        $config = is_string($config) ? new Config($config) : $config;
        $transport ??= new CurlTransport($config->timeout, $config->connectTimeout);

        $this->api = new ApiClient($config, $transport);
        $this->customers = new Customers($this->api);
        $this->products = new Products($this->api);
        $this->coupons = new Coupons($this->api);
        $this->checkouts = new Checkouts($this->api);
        $this->paymentLinks = new PaymentLinks($this->api);
        $this->transparents = new Transparents($this->api);
        $this->subscriptions = new Subscriptions($this->api);
        $this->customerPortal = new CustomerPortal($this->api);
        $this->payouts = new Payouts($this->api);
        $this->pix = new Pix($this->api);
        $this->subAccounts = new SubAccounts($this->api);
        $this->bankStatement = new BankStatement($this->api);
        $this->stores = new Stores($this->api);
        $this->webhooks = new Webhooks($this->api);
        $this->disputes = new Disputes($this->api);
    }

    /**
     * Métricas públicas de receita. Usam o token `mrr_` do plugin Public MRR, não a chave da API.
     */
    public function publicMrr(#[SensitiveParameter] string $token): PublicMrr
    {
        return new PublicMrr($this->api->withApiKey($token));
    }
}
