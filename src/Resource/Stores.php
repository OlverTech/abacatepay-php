<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Model\Store;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Loja dona da chave de API.
 */
final readonly class Stores extends Resource
{
    public function get(): Store
    {
        return new Store($this->api->get('/stores/get'));
    }

    /**
     * Rota presente só no OpenAPI: não tem página na documentação nem permissão listada.
     *
     * @return Page<Store>
     */
    public function list(?PageQuery $page = null, ?string $id = null, ?string $name = null): Page
    {
        $query = self::filters(['id' => $id, 'name' => $name], $page);

        return $this->api->page('/stores/list', Store::class, $query);
    }
}
