<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Model;

use OlverTech\AbacatePay\Enum\BalanceEffect;
use OlverTech\AbacatePay\Enum\MovementCategory;
use OlverTech\AbacatePay\Enum\TransactionMethod;

/**
 * Movimentação de saldo. O valor é sempre positivo: o sentido vem de `balanceEffect`.
 */
final readonly class StatementMovement extends Model
{
    public ?int $amount;
    public ?string $kind;
    public ?TransactionMethod $method;
    public ?string $description;
    public ?MovementCategory $category;
    public ?BalanceEffect $balanceEffect;

    public function __construct(array $raw)
    {
        parent::__construct($raw);

        $data = new Data($raw);
        $this->amount = $data->int('amount');
        $this->kind = $data->string('kind');
        $this->method = $data->enum('method', TransactionMethod::class);
        $this->description = $data->string('description');
        $this->category = $data->enum('category', MovementCategory::class);
        $this->balanceEffect = $data->enum('balanceEffect', BalanceEffect::class);
    }
}
