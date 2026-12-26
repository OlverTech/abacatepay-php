<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Enum\ChargeStatus;
use OlverTech\AbacatePay\Enum\TransactionMethod;
use OlverTech\AbacatePay\Model\ChargeStatusCheck;
use OlverTech\AbacatePay\Model\Quote;
use OlverTech\AbacatePay\Model\Refund;
use OlverTech\AbacatePay\Model\TransparentCharge;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\PageQuery;
use OlverTech\AbacatePay\Request\TransparentRequest;

/**
 * Checkout transparente: Pix, boleto e cartão dentro do próprio site.
 */
final readonly class Transparents extends Resource
{
    public function create(TransparentRequest $charge): TransparentCharge
    {
        $body = ['method' => $charge->method()->value, 'data' => $charge->toArray()];

        return new TransparentCharge($this->api->post('/transparents/create', $body, $charge->isIdempotent()));
    }

    /**
     * Calcula o desconto do cupom e as opções de parcela, sem criar cobrança.
     */
    public function quote(int $amount, ?string $coupon = null, ?bool $passFeesToCustomer = null): Quote
    {
        return new Quote($this->api->get('/transparents/quote', self::filters([
            'amount' => $amount,
            'coupon' => $coupon,
            'passFeesToCustomer' => $passFeesToCustomer,
        ])));
    }

    public function get(string $id): TransparentCharge
    {
        return new TransparentCharge($this->api->get('/transparents/get', ['id' => self::id($id)]));
    }

    /**
     * Situação de uma cobrança Pix. Para boleto e cartão, use `get()`.
     */
    public function check(string $id): ChargeStatusCheck
    {
        return new ChargeStatusCheck($this->api->get('/transparents/check', ['id' => self::id($id)]));
    }

    /**
     * @param TransactionMethod|null $method o Pix do checkout transparente é `PixQrcode`
     *
     * @return Page<TransparentCharge>
     */
    public function list(
        ?PageQuery $page = null,
        ?string $id = null,
        ?string $externalId = null,
        ?ChargeStatus $status = null,
        ?TransactionMethod $method = null,
    ): Page {
        return $this->api->page('/transparents/list', TransparentCharge::class, self::filters([
            'id' => $id,
            'externalId' => $externalId,
            'status' => $status,
            'method' => $method,
        ], $page));
    }

    /**
     * Marca um Pix como pago. Só funciona com chave do Modo Teste.
     */
    public function simulatePayment(string $id): TransparentCharge
    {
        return new TransparentCharge($this->api->postById('/transparents/simulate-payment', self::id($id)));
    }

    /**
     * Reembolsa o valor total de um Pix ou cartão. Boleto não tem reembolso.
     */
    public function refund(string $id, ?string $reason = null): Refund
    {
        $body = self::filters(['id' => self::id($id), 'reason' => $reason]);

        return new Refund($this->api->post('/transparents/refund', $body));
    }
}
