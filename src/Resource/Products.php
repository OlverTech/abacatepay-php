<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Enum\ProductStatus;
use OlverTech\AbacatePay\Model\Product;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\CreateProduct;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Catálogo de produtos avulsos e de assinatura.
 */
final readonly class Products extends Resource
{
    public function create(CreateProduct $product): Product
    {
        return new Product($this->api->post('/products/create', $product->toArray()));
    }

    public function get(?string $id = null, ?string $externalId = null, ?string $name = null): Product
    {
        $query = self::lookup(['id' => $id, 'externalId' => $externalId, 'name' => $name]);

        return new Product($this->api->get('/products/get', $query));
    }

    /**
     * @return Page<Product>
     */
    public function list(
        ?PageQuery $page = null,
        ?string $id = null,
        ?string $externalId = null,
        ?ProductStatus $status = null,
        ?string $keyword = null,
        ?string $name = null,
        ?string $currency = null,
    ): Page {
        return $this->api->page('/products/list', Product::class, self::filters([
            'id' => $id,
            'externalId' => $externalId,
            'status' => $status,
            'keyword' => $keyword,
            'name' => $name,
            'currency' => $currency,
        ], $page));
    }

    /**
     * Irreversível. O produto é arquivado e some da listagem e da busca.
     */
    public function delete(string $id): Product
    {
        return new Product($this->api->postById('/products/delete', self::id($id)));
    }
}
