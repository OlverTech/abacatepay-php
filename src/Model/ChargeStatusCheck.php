<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\ChargeStatus;

/**
 * Situação resumida de uma cobrança Pix.
 */
final readonly class ChargeStatusCheck extends Model
{
    public string $id;
    public ?ChargeStatus $status;
    public ?DateTimeImmutable $expiresAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->status = $data->enum('status', ChargeStatus::class);
        $this->expiresAt = $data->date('expiresAt');
    }
}
