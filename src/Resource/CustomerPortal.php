<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Model\CustomerPortalLink;

/**
 * Portal em que o cliente vê pagamentos, pede reembolso, cancela a assinatura e troca o cartão.
 */
final readonly class CustomerPortal extends Resource
{
    /**
     * Gera o link do portal. Os mesmos ids devolvem o mesmo link.
     */
    public function create(string $customerId, string $checkoutId): CustomerPortalLink
    {
        $body = ['customerId' => self::id($customerId), 'checkoutId' => self::id($checkoutId)];

        return new CustomerPortalLink($this->api->post('/customer-portal/create', $body, idempotent: true));
    }
}
