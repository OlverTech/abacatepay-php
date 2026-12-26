<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Enum\CheckoutStatus;
use OlverTech\AbacatePay\Enum\PaymentMethod;
use OlverTech\AbacatePay\Model\Checkout;
use OlverTech\AbacatePay\Model\Refund;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\CreatePaymentLink;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Links de pagamento: checkouts que aceitam vários pagamentos.
 */
final readonly class PaymentLinks extends Resource
{
    public function create(CreatePaymentLink $link): Checkout
    {
        $idempotent = trim($link->externalId ?? '') !== '';

        return new Checkout($this->api->post('/payment-links/create', $link->toArray(), $idempotent));
    }

    public function get(
        ?string $id = null,
        ?string $externalId = null,
        ?string $customerId = null,
        ?PaymentMethod $method = null,
    ): Checkout {
        return new Checkout($this->api->get('/payment-links/get', self::lookup(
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
        return $this->api->page('/payment-links/list', Checkout::class, self::filters([
            'id' => $id,
            'externalId' => $externalId,
            'status' => $status,
            'keyword' => $keyword,
            'customerId' => $customerId,
            'method' => $method,
        ], $page));
    }

    /**
     * Reembolsa o valor total de um pagamento do link, que continua ativo.
     *
     * @param string $id o pagamento (`char_`, `pix_char_`, `card_`); o `bill_` do link é recusado
     */
    public function refund(string $id, ?string $reason = null): Refund
    {
        $body = self::filters(['id' => self::id($id), 'reason' => $reason]);

        return new Refund($this->api->post('/payment-links/refund', $body));
    }

    /**
     * Exclui um link que ainda não foi pago.
     */
    public function delete(string $id): Checkout
    {
        return new Checkout($this->api->postById('/payment-links/delete', self::id($id)));
    }
}
