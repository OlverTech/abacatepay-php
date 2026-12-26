<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Webhook;

use OlverTech\AbacatePay\Enum\WebhookEventType;
use OlverTech\AbacatePay\Exception\UnexpectedResponseException;
use OlverTech\AbacatePay\Model\Data;

/**
 * Evento de webhook. Um evento que o SDK ainda não conhece chega nesta classe, com `type` `null`.
 *
 * Guarde o `id` para descartar entregas repetidas: ele é o mesmo em todas as retentativas automáticas.
 */
readonly class WebhookEvent
{
    public string $id;

    /** Nome do evento como chegou. */
    public string $name;

    public ?WebhookEventType $type;

    public ?int $apiVersion;

    public ?bool $devMode;

    /** @var array<array-key, mixed> */
    public array $data;

    /**
     * @param array<array-key, mixed> $payload
     */
    public function __construct(array $payload)
    {
        $envelope = new Data($payload);
        $this->id = $envelope->requiredString('id');
        $this->name = $envelope->requiredString('event');
        $this->type = $envelope->enum('event', WebhookEventType::class);
        $this->apiVersion = $envelope->int('apiVersion');
        $this->devMode = $envelope->bool('devMode');
        $this->data = $envelope->map('data');
    }

    /**
     * @param array<array-key, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        $name = (new Data($payload))->requiredString('event');

        // `checkout.lost` e os demais eventos conhecidos seguem o formato do seu grupo.
        return match (WebhookEventType::tryFrom($name) === null ? null : strstr($name, '.', true)) {
            'checkout' => new CheckoutEvent($payload),
            'transparent' => new TransparentEvent($payload),
            'subscription' => new SubscriptionEvent($payload),
            'payout', 'transfer' => new TransactionEvent($payload),
            'pix_key' => new PixKeyEvent($payload),
            default => new self($payload),
        };
    }

    /**
     * @template T of object
     *
     * @param T|null $value
     *
     * @return T
     */
    protected static function required(?object $value, string $field): object
    {
        return $value ?? throw new UnexpectedResponseException("O evento da AbacatePay veio sem 'data.{$field}'.");
    }
}
