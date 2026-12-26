<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use OlverTech\AbacatePay\Enum\PaymentMethod;

/**
 * Dados de um checkout de assinatura. Todos os produtos precisam ter o mesmo `cycle`.
 */
final readonly class CreateSubscription extends Payload
{
    /**
     * @param list<CheckoutItem> $items
     * @param list<PaymentMethod>|null $methods
     * @param list<string>|null $coupons
     * @param array<string, mixed>|null $metadata
     */
    public function __construct(
        public array $items,
        public ?array $methods = null,
        public ?string $customerId = null,
        public ?string $externalId = null,
        public ?string $returnUrl = null,
        public ?string $completionUrl = null,
        public ?array $coupons = null,
        public ?string $upSellProductId = null,
        public ?CardSettings $card = null,
        public ?RetryPolicy $retryPolicy = null,
        public ?array $metadata = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'items' => $this->items,
            'methods' => $this->methods,
            'customerId' => $this->customerId,
            'externalId' => $this->externalId,
            'returnUrl' => $this->returnUrl,
            'completionUrl' => $this->completionUrl,
            'coupons' => $this->coupons,
            'upSellProductId' => $this->upSellProductId,
            'card' => $this->card,
            'retryPolicy' => $this->retryPolicy,
            'metadata' => self::map($this->metadata),
        ]);
    }
}
