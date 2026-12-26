<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Model\Customer;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\CreateCustomer;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Clientes da loja.
 */
final readonly class Customers extends Resource
{
    /**
     * Cria o cliente ou atualiza o que já existe com o mesmo CPF/CNPJ, e-mail ou celular.
     */
    public function create(CreateCustomer $customer): Customer
    {
        return new Customer($this->api->post('/customers/create', $customer->toArray(), idempotent: true));
    }

    public function get(?string $id = null, ?string $email = null, ?string $taxId = null): Customer
    {
        $query = self::lookup(['id' => $id, 'email' => $email, 'taxId' => $taxId]);

        return new Customer($this->api->get('/customers/get', $query));
    }

    /**
     * @return Page<Customer>
     */
    public function list(
        ?PageQuery $page = null,
        ?string $id = null,
        ?string $email = null,
        ?string $taxId = null,
        ?string $name = null,
        ?string $cellphone = null,
    ): Page {
        return $this->api->page('/customers/list', Customer::class, self::filters([
            'id' => $id,
            'email' => $email,
            'taxId' => $taxId,
            'name' => $name,
            'cellphone' => $cellphone,
        ], $page));
    }

    /**
     * Irreversível. As cobranças e as assinaturas do cliente continuam valendo.
     */
    public function delete(string $id): Customer
    {
        return new Customer($this->api->postById('/customers/delete', self::id($id)));
    }
}
