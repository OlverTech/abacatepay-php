<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use DateTimeInterface;
use OlverTech\AbacatePay\Enum\PaymentMethod;

/**
 * Cobrança por boleto. A documentação não garante que `externalId` evite um boleto repetido.
 */
final readonly class CreateBoletoCharge extends Payload implements TransparentRequest
{
    /**
     * @param int $amount em centavos, a partir de 300
     * @param DateTimeInterface|null $dueDate a API usa 3 dias úteis quando não vem
     * @param array<string, mixed>|null $metadata
     */
    public function __construct(
        public int $amount,
        public ChargeCustomer $customer,
        public ?DateTimeInterface $dueDate = null,
        public ?string $externalId = null,
        public ?string $description = null,
        public ?Interest $interest = null,
        public ?Fine $fine = null,
        public ?string $coupon = null,
        public ?array $metadata = null,
        public ?Utm $utm = null,
    ) {
    }

    public function method(): PaymentMethod
    {
        return PaymentMethod::Boleto;
    }

    public function isIdempotent(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        return self::filled([
            'amount' => $this->amount,
            'customer' => $this->customer,
            'dueDate' => $this->dueDate?->format('Y-m-d'),
            'externalId' => $this->externalId,
            'description' => $this->description,
            'interest' => $this->interest,
            'fine' => $this->fine,
            'coupon' => $this->coupon,
            'metadata' => self::map($this->metadata),
            'utm' => $this->utm,
        ]);
    }
}
