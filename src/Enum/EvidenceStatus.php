<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Situação do envio de uma evidência de disputa.
 */
enum EvidenceStatus: string
{
    case PendingUpload = 'PENDING_UPLOAD';
    case Queued = 'QUEUED';
    case Sending = 'SENDING';
    case Sent = 'SENT';
    case Failed = 'FAILED';
}
