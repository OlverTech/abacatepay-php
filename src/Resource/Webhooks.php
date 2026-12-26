<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Model\Webhook;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\CreateWebhook;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Cadastro de webhooks. Um webhook não pode ser editado: crie outro e exclua o antigo.
 */
final readonly class Webhooks extends Resource
{
    public function create(CreateWebhook $webhook): Webhook
    {
        return new Webhook($this->api->post('/webhooks/create', $webhook->toArray()));
    }

    public function get(string $id): Webhook
    {
        return new Webhook($this->api->get('/webhooks/get', ['id' => self::id($id)]));
    }

    /**
     * @param string|null $search parte do nome, do id ou da URL
     *
     * @return Page<Webhook>
     */
    public function list(?PageQuery $page = null, ?string $id = null, ?string $search = null): Page
    {
        $query = self::filters(['id' => $id, 'search' => $search], $page);

        return $this->api->page('/webhooks/list', Webhook::class, $query);
    }

    /**
     * Irreversível. As entregas pendentes são descartadas.
     */
    public function delete(string $id): void
    {
        $this->api->postByIdWithoutData('/webhooks/delete', self::id($id));
    }
}
