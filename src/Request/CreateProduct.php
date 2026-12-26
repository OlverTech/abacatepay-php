<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use OlverTech\AbacatePay\Enum\BillingCycle;

/**
 * Dados de um produto. `price` em centavos; com `cycle`, o produto é de assinatura.
 */
final readonly class CreateProduct extends Payload
{
    public function __construct(
        public string $externalId,
        public string $name,
        public int $price,
        public ?string $description = null,
        public ?BillingCycle $cycle = null,
        public ?int $trialDays = null,
        public ?string $imageUrl = null,
        public ?string $fileUrl = null,
        public string $currency = 'BRL',
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'externalId' => $this->externalId,
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'cycle' => $this->cycle,
            'trialDays' => $this->trialDays,
            'imageUrl' => $this->imageUrl,
            'fileUrl' => $this->fileUrl,
            'currency' => $this->currency,
        ]);
    }
}
