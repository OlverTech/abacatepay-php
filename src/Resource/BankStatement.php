<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Enum\TransactionMethod;
use OlverTech\AbacatePay\Enum\TransactionStatus;
use OlverTech\AbacatePay\Model\StatementEntry;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Extrato da conta.
 */
final readonly class BankStatement extends Resource
{
    /**
     * Sem `status`, as transações pendentes ficam de fora; sem `kind`, as que não alteram o saldo disponível.
     *
     * @param string|null $kind tipo da transação, como `DEPOSIT`, `WITHDRAW` ou `REFUND`
     * @param string|null $search parte do id da transação
     *
     * @return Page<StatementEntry>
     */
    public function list(
        ?PageQuery $page = null,
        ?TransactionStatus $status = null,
        ?TransactionMethod $method = null,
        ?string $kind = null,
        ?string $search = null,
    ): Page {
        return $this->api->page('/bank-statement/list', StatementEntry::class, self::filters([
            'status' => $status,
            'method' => $method,
            'kind' => $kind,
            'search' => $search,
        ], $page));
    }
}
