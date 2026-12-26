<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use BackedEnum;
use DateTimeImmutable;
use Exception;
use OlverTech\AbacatePay\Exception\UnexpectedResponseException;

/**
 * Leitura tolerante de um objeto JSON.
 *
 * @internal
 */
final readonly class Data
{
    /**
     * @param array<array-key, mixed> $values
     */
    public function __construct(private array $values)
    {
    }

    public function requiredString(string $key): string
    {
        return $this->string($key)
            ?? throw new UnexpectedResponseException("A resposta da AbacatePay veio sem o campo '{$key}'.");
    }

    public function string(string $key): ?string
    {
        $value = $this->values[$key] ?? null;

        return is_string($value) ? $value : null;
    }

    public function int(string $key): ?int
    {
        $value = $this->values[$key] ?? null;

        if (is_float($value) && floor($value) === $value && abs($value) < PHP_INT_MAX) {
            return (int) $value;
        }

        return is_int($value) ? $value : null;
    }

    public function bool(string $key): ?bool
    {
        $value = $this->values[$key] ?? null;

        return is_bool($value) ? $value : null;
    }

    public function date(string $key): ?DateTimeImmutable
    {
        $value = $this->string($key);

        if ($value === null || $value === '') {
            return null;
        }

        try {
            return new DateTimeImmutable($value);
        } catch (Exception) {
            return null;
        }
    }

    /**
     * @return array<array-key, mixed>
     */
    public function map(string $key): array
    {
        $value = $this->values[$key] ?? null;

        return is_array($value) ? $value : [];
    }

    /**
     * @return list<string>
     */
    public function keys(): array
    {
        return array_map(strval(...), array_keys($this->values));
    }

    /**
     * @template T of BackedEnum
     *
     * @param class-string<T> $enum
     *
     * @return T|null
     */
    public function enum(string $key, string $enum): ?BackedEnum
    {
        $value = $this->string($key);

        return $value === null ? null : $enum::tryFrom($value);
    }

    /**
     * @template T of BackedEnum
     *
     * @param class-string<T> $enum
     *
     * @return list<T>
     */
    public function enums(string $key, string $enum): array
    {
        $cases = array_map(static fn (string $value): ?BackedEnum => $enum::tryFrom($value), $this->strings($key));

        return array_values(array_filter($cases, static fn (?BackedEnum $case): bool => $case !== null));
    }

    /**
     * @return list<string>
     */
    public function strings(string $key): array
    {
        return array_values(array_filter($this->map($key), is_string(...)));
    }

    /**
     * @template T of Model
     *
     * @param class-string<T> $model
     *
     * @return T|null
     */
    public function object(string $key, string $model): ?Model
    {
        $value = $this->map($key);

        return $value === [] ? null : new $model($value);
    }

    /**
     * @template T of Model
     *
     * @param class-string<T> $model
     *
     * @return list<T>
     */
    public function objects(string $key, string $model): array
    {
        $rows = array_filter($this->map($key), is_array(...));

        return array_values(array_map(static fn (array $row): Model => new $model($row), $rows));
    }
}
