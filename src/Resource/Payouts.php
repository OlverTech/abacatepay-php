<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Model\Transaction;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\CreatePayout;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Saques do saldo para a conta da própria empresa. Não existem no Modo Teste.
 */
final readonly class Payouts extends Resource
{
    public function create(CreatePayout $payout): Transaction
    {
        $idempotent = trim($payout->externalId ?? '') !== '';

        return new Transaction($this->api->post('/payouts/create', $payout->toArray(), $idempotent));
    }

    public function get(?string $id = null, ?string $externalId = null): Transaction
    {
        $query = self::lookup(['id' => $id, 'externalId' => $externalId]);

        return new Transaction($this->api->get('/payouts/get', $query));
    }

    /**
     * @return Page<Transaction>
     */
    public function list(?PageQuery $page = null, ?string $id = null): Page
    {
        return $this->api->page('/payouts/list', Transaction::class, self::filters(['id' => $id], $page));
    }
}
