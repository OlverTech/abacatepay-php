<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\EvidenceStatus;

/**
 * Evidência de uma disputa.
 */
final readonly class Evidence extends Model
{
    public string $id;
    public ?string $disputeId;
    public ?EvidenceStatus $status;
    public ?string $fileName;
    public ?string $contentType;
    public ?int $fileSize;
    public ?string $error;
    public ?DateTimeImmutable $sentAt;
    public ?DateTimeImmutable $createdAt;
    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->disputeId = $data->string('disputeId');
        $this->status = $data->enum('status', EvidenceStatus::class);
        $this->fileName = $data->string('fileName');
        $this->contentType = $data->string('contentType');
        $this->fileSize = $data->int('fileSize');
        $this->error = $data->string('error');
        $this->sentAt = $data->date('sentAt');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
