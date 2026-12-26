<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use DateTimeImmutable;

/**
 * Webhook cadastrado. `events` traz os nomes como a API devolveu.
 */
final readonly class Webhook extends Model
{
    public string $id;

    public ?string $name;

    public ?string $endpoint;

    /** @var list<string> */
    public array $events;

    public ?bool $v2;

    public ?bool $devMode;

    public ?DateTimeImmutable $createdAt;

    public ?DateTimeImmutable $updatedAt;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->id = $data->requiredString('id');
        $this->name = $data->string('name');
        $this->endpoint = $data->string('endpoint');
        $this->events = $data->strings('events');
        $this->v2 = $data->bool('v2');
        $this->devMode = $data->bool('devMode');
        $this->createdAt = $data->date('createdAt');
        $this->updatedAt = $data->date('updatedAt');
    }
}
