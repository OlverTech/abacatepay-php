<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use OlverTech\AbacatePay\Enum\PaymentMethod;

/**
 * Cobrança Pix. Com `externalId`, repetir a criação devolve a cobrança ainda pendente.
 */
final readonly class CreatePixCharge extends Payload implements TransparentRequest
{
    /**
     * @param int $amount em centavos, a partir de 100
     * @param int|null $expiresIn em segundos, a partir de 300; a API usa 24 horas quando não vem
     * @param list<Split>|null $splits
     * @param array<string, mixed>|null $metadata
     */
    public function __construct(
        public int $amount,
        public ?ChargeCustomer $customer = null,
        public ?string $externalId = null,
        public ?string $description = null,
        public ?int $expiresIn = null,
        public ?bool $ensureSameTaxId = null,
        public ?string $coupon = null,
        public ?array $splits = null,
        public ?array $metadata = null,
        public ?Utm $utm = null,
    ) {
    }

    public function method(): PaymentMethod
    {
        return PaymentMethod::Pix;
    }

    public function isIdempotent(): bool
    {
        return trim($this->externalId ?? '') !== '';
    }

    public function toArray(): array
    {
        return self::filled([
            'amount' => $this->amount,
            'customer' => $this->customer,
            'externalId' => $this->externalId,
            'description' => $this->description,
            'expiresIn' => $this->expiresIn,
            'ensureSameTaxId' => $this->ensureSameTaxId,
            'coupon' => $this->coupon,
            'splits' => $this->splits,
            'metadata' => self::map($this->metadata),
            'utm' => $this->utm,
        ]);
    }
}
