<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Model\SubAccount;
use OlverTech\AbacatePay\Model\Transaction;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\CreateSubAccount;
use OlverTech\AbacatePay\Request\PageQuery;
use OlverTech\AbacatePay\Request\WithdrawFromSubAccount;

/**
 * Subcontas de vendedores, usadas no split de Pix.
 */
final readonly class SubAccounts extends Resource
{
    public function create(CreateSubAccount $subAccount): SubAccount
    {
        $data = $this->api->post('/sub-accounts/create', $subAccount->toArray(), idempotent: true);

        return new SubAccount($data);
    }

    public function get(string $id): SubAccount
    {
        return new SubAccount($this->api->get('/sub-accounts/get', ['id' => self::id($id)]));
    }

    /**
     * @return Page<SubAccount>
     */
    public function list(?PageQuery $page = null, ?string $taxId = null, ?string $externalId = null): Page
    {
        $query = self::filters(['taxId' => $taxId, 'externalId' => $externalId], $page);

        return $this->api->page('/sub-accounts/list', SubAccount::class, $query);
    }

    /**
     * Saca para a chave CPF/CNPJ do titular da subconta.
     */
    public function withdraw(WithdrawFromSubAccount $withdrawal): Transaction
    {
        $idempotent = trim($withdrawal->externalId) !== '';

        return new Transaction($this->api->post('/sub-accounts/withdraw', $withdrawal->toArray(), $idempotent));
    }
}
