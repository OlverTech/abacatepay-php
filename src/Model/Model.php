<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

/**
 * Base dos objetos devolvidos pela API.
 *
 * Fora o `id`, todo campo pode vir `null`: a API acrescenta e omite campos, e um valor de enum que o SDK
 * ainda não conhece também vira `null`. O conteúdo original fica sempre em `$raw`.
 *
 * @phpstan-consistent-constructor
 */
abstract readonly class Model
{
    /**
     * @param array<array-key, mixed> $raw
     */
    public function __construct(public array $raw)
    {
    }
}
