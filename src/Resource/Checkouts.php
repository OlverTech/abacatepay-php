<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Enum\CheckoutStatus;
use OlverTech\AbacatePay\Enum\PaymentMethod;
use OlverTech\AbacatePay\Model\Checkout;
use OlverTech\AbacatePay\Model\Refund;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\CreateCheckout;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Checkouts de pagamento único.
 */
final readonly class Checkouts extends Resource
{
    public function create(CreateCheckout $checkout): Checkout
    {
        $idempotent = trim($checkout->externalId ?? '') !== '';

        return new Checkout($this->api->post('/checkouts/create', $checkout->toArray(), $idempotent));
    }

    public function get(
        ?string $id = null,
        ?string $externalId = null,
        ?string $customerId = null,
        ?PaymentMethod $method = null,
    ): Checkout {
        return new Checkout($this->api->get('/checkouts/get', self::lookup(
            ['id' => $id, 'externalId' => $externalId, 'customerId' => $customerId],
            ['method' => $method],
        )));
    }

    /**
     * @return Page<Checkout>
     */
    public function list(
        ?PageQuery $page = null,
        ?string $id = null,
        ?string $externalId = null,
        ?CheckoutStatus $status = null,
        ?string $keyword = null,
        ?string $customerId = null,
        ?PaymentMethod $method = null,
    ): Page {
        return $this->api->page('/checkouts/list', Checkout::class, self::filters([
            'id' => $id,
            'externalId' => $externalId,
            'status' => $status,
            'keyword' => $keyword,
            'customerId' => $customerId,
            'method' => $method,
        ], $page));
    }

    /**
     * Reembolsa o valor total. Um pagamento já reembolsado responde erro e não gera outro reembolso.
     *
     * @param string $id o checkout (`bill_`) ou um pagamento dele (`char_`, `pix_char_`, `card_`)
     */
    public function refund(string $id, ?string $reason = null): Refund
    {
        $body = self::filters(['id' => self::id($id), 'reason' => $reason]);

        return new Refund($this->api->post('/checkouts/refund', $body));
    }

    /**
     * Exclui um checkout que ainda não foi pago.
     */
    public function delete(string $id): Checkout
    {
        return new Checkout($this->api->postById('/checkouts/delete', self::id($id)));
    }
}
