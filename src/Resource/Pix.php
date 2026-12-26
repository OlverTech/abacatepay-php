<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Model\Transaction;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\PageQuery;
use OlverTech\AbacatePay\Request\SendPix;

/**
 * Envio de Pix do saldo para terceiros. Não existe no Modo Teste.
 */
final readonly class Pix extends Resource
{
    /**
     * Repetir com o mesmo `externalId` e `amount` devolve o envio existente, mesmo que ele tenha falhado.
     */
    public function send(SendPix $pix): Transaction
    {
        $idempotent = trim($pix->externalId) !== '';

        return new Transaction($this->api->post('/pix/send', $pix->toArray(), $idempotent));
    }

    public function get(?string $id = null, ?string $externalId = null): Transaction
    {
        $query = self::lookup(['id' => $id, 'externalId' => $externalId]);

        return new Transaction($this->api->get('/pix/get', $query));
    }

    /**
     * A documentação se contradiz: a página diz que a rota lista e pagina; o OpenAPI, que o `id` é obrigatório.
     *
     * @return Page<Transaction>
     */
    public function list(?PageQuery $page = null, ?string $id = null, ?string $externalId = null): Page
    {
        $query = self::filters(['id' => $id, 'externalId' => $externalId], $page);

        return $this->api->page('/pix/list', Transaction::class, $query);
    }
}
