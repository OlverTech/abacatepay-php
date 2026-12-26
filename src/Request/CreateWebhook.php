<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use OlverTech\AbacatePay\Enum\WebhookEventType;
use SensitiveParameter;

/**
 * Dados de um webhook. `endpoint` precisa ser HTTPS e público; `secret`, ter 32 caracteres ou mais.
 */
final readonly class CreateWebhook extends Payload
{
    /**
     * @param list<WebhookEventType> $events
     */
    public function __construct(
        public string $name,
        public string $endpoint,
        #[SensitiveParameter]
        private string $secret,
        public array $events,
    ) {
    }

    public function toArray(): array
    {
        return self::filled([
            'name' => $this->name,
            'endpoint' => $this->endpoint,
            'secret' => $this->secret,
            'events' => $this->events,
        ]);
    }
}
