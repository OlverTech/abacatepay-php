<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use DateTimeInterface;
use OlverTech\AbacatePay\Enum\DiscountKind;

/**
 * Dados de um cupom. `maxRedeems` `-1` libera usos ilimitados.
 */
final readonly class CreateCoupon extends Payload
{
    public function __construct(
        public string $code,
        public DiscountKind $discountKind,
        public int $discount,
        public int $maxRedeems = -1,
        public ?string $notes = null,
        public ?DateTimeInterface $startsAt = null,
        public ?DateTimeInterface $expiresAt = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'code' => $this->code,
            'discountKind' => $this->discountKind,
            'discount' => $this->discount,
            'maxRedeems' => $this->maxRedeems,
            'notes' => $this->notes,
            'startsAt' => $this->startsAt?->format(DateTimeInterface::ATOM),
            'expiresAt' => $this->expiresAt?->format(DateTimeInterface::ATOM),
        ]);
    }
}
