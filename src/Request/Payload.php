<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Request;

use BackedEnum;
use SensitiveParameter;
use stdClass;

/**
 * Base dos dados enviados à API.
 */
abstract readonly class Payload
{
    /**
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;

    /**
     * Tira os campos `null` e troca enums e objetos pelos valores que a API espera.
     *
     * @param array<string, mixed> $values
     *
     * @return array<string, mixed>
     */
    protected static function filled(#[SensitiveParameter] array $values): array
    {
        return array_map(self::value(...), array_filter($values, static fn (mixed $value): bool => $value !== null));
    }

    /**
     * Mantém o objeto livre como `{}` no JSON mesmo quando está vazio.
     *
     * @param array<string, mixed>|null $values
     */
    protected static function map(?array $values): ?stdClass
    {
        return $values === null ? null : (object) $values;
    }

    private static function value(#[SensitiveParameter] mixed $value): mixed
    {
        return match (true) {
            $value instanceof BackedEnum => $value->value,
            $value instanceof self => $value->toArray(),
            is_array($value) => array_map(self::value(...), $value),
            default => $value,
        };
    }
}
