<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\CouponStatus;
use OlverTech\AbacatePay\Enum\DiscountKind;

/**
 * Cupom de desconto. O `id` é o próprio código do cupom.
 */
final readonly class Coupon extends Model
{
    public string $id;

    public ?string $notes;

    public ?int $maxRedeems;

    public ?int $redeemsCount;

    public ?DiscountKind $discountKind;

    public ?int $discount;

    public ?CouponStatus $status;

    /** @var array<array-key, mixed> */
    public array $metadata;

    public ?bool $devMode;

    public ?DateTimeImmutable $createdAt;

    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->notes = $data->string('notes');
        $this->maxRedeems = $data->int('maxRedeems');
        $this->redeemsCount = $data->int('redeemsCount');
        $this->discountKind = $data->enum('discountKind', DiscountKind::class);
        $this->discount = $data->int('discount');
        $this->status = $data->enum('status', CouponStatus::class);
        $this->metadata = $data->map('metadata');
        $this->devMode = $data->bool('devMode');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
