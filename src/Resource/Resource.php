<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use BackedEnum;
use OlverTech\AbacatePay\ApiClient;
use OlverTech\AbacatePay\Exception\InvalidInputException;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Base dos recursos da API.
 */
abstract readonly class Resource
{
    /**
     * @internal
     */
    final public function __construct(protected ApiClient $api)
    {
    }

    protected static function id(string $id): string
    {
        return trim($id) === '' ? throw new InvalidInputException('Informe o id.') : $id;
    }

    /**
     * Exige ao menos um identificador, para nunca receber um registro qualquer.
     *
     * @param array<string, string|null> $identifiers
     * @param array<string, BackedEnum|null> $filters
     *
     * @return array<string, mixed>
     */
    protected static function lookup(array $identifiers, array $filters = []): array
    {
        $given = array_filter($identifiers, static fn (?string $value): bool => trim($value ?? '') !== '');

        if ($given === []) {
            $names = implode(', ', array_keys($identifiers));

            throw new InvalidInputException("Informe ao menos um destes: {$names}.");
        }

        return $given + self::filters($filters);
    }

    /**
     * @param array<string, mixed> $filters
     *
     * @return array<string, mixed>
     */
    protected static function filters(array $filters, ?PageQuery $page = null): array
    {
        $given = array_filter($filters, static fn (mixed $value): bool => $value !== null);

        return ($page?->toArray() ?? []) + array_map(
            static fn (mixed $value): mixed => $value instanceof BackedEnum ? $value->value : $value,
            $given,
        );
    }
}
