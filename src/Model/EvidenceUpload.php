<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;
use OlverTech\AbacatePay\Enum\EvidenceStatus;

/**
 * Envio de evidência reservado. O arquivo vai por `PUT` para `uploadUrl`.
 */
final readonly class EvidenceUpload extends Model
{
    public string $id;
    public ?string $disputeId;
    public ?EvidenceStatus $status;
    public ?string $fileName;
    public ?string $contentType;
    public ?int $fileSize;
    public ?string $uploadUrl;
    public ?int $expiresIn;
    public ?DateTimeImmutable $createdAt;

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
        $this->uploadUrl = $data->string('uploadUrl');
        $this->expiresIn = $data->int('expiresIn');
        $this->createdAt = $data->date('createdAt');
    }
}
