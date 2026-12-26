<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use DateTimeInterface;
use OlverTech\AbacatePay\Enum\PaymentMethod;

/**
 * Dados de um checkout. Com `externalId`, repetir a criação devolve o checkout que já existe.
 */
final readonly class CreateCheckout extends Payload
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
        public ?DateTimeInterface $dueDate = null,
        public ?Interest $interest = null,
        public ?Fine $fine = null,
        public ?CardSettings $card = null,
        public ?PixDiscount $pixDiscount = null,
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
            'dueDate' => $this->dueDate?->format('Y-m-d'),
            'interest' => $this->interest,
            'fine' => $this->fine,
            'card' => $this->card,
            'pix' => $this->pixDiscount === null ? null : ['discount' => $this->pixDiscount],
            'metadata' => self::map($this->metadata),
        ]);
    }
}
