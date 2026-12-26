<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

/**
 * Envio de Pix a terceiros. `externalId` é a chave de idempotência, compartilhada com os saques.
 */
final readonly class SendPix extends Payload
{
    public function __construct(
        public int $amount,
        public string $externalId,
        public PixKey $pix,
        public ?string $description = null,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'amount' => $this->amount,
            'externalId' => $this->externalId,
            'pix' => $this->pix,
            'description' => $this->description,
        ]);
    }
}
