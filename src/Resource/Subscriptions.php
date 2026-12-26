<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Enum\CheckoutStatus;
use OlverTech\AbacatePay\Enum\PaymentMethod;
use OlverTech\AbacatePay\Enum\SubscriptionStatus;
use OlverTech\AbacatePay\Enum\UsageAction;
use OlverTech\AbacatePay\Exception\InvalidInputException;
use OlverTech\AbacatePay\Model\Checkout;
use OlverTech\AbacatePay\Model\PlanChange;
use OlverTech\AbacatePay\Model\Subscription;
use OlverTech\AbacatePay\Model\UsageRecord;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\CreateSubscription;
use OlverTech\AbacatePay\Request\PageQuery;
use OlverTech\AbacatePay\Request\PlanItem;

/**
 * Assinaturas (`subs_...`) e os checkouts que as originam (`bill_...`).
 */
final readonly class Subscriptions extends Resource
{
    /**
     * Cria o checkout de assinatura. A assinatura só existe depois que o cliente paga na `url`.
     */
    public function create(CreateSubscription $subscription): Checkout
    {
        $idempotent = trim($subscription->externalId ?? '') !== '';

        return new Checkout($this->api->post('/subscriptions/create', $subscription->toArray(), $idempotent));
    }

    /**
     * Com mais de uma assinatura no filtro, a API devolve a mais recente.
     *
     * @param string|null $externalId o `externalId` do checkout que originou a assinatura
     */
    public function get(?string $id = null, ?string $externalId = null, ?string $customerId = null): Subscription
    {
        $query = self::lookup(['id' => $id, 'externalId' => $externalId, 'customerId' => $customerId]);

        return new Subscription($this->api->get('/subscriptions/get', $query));
    }

    /**
     * @return Page<Subscription>
     */
    public function list(
        ?PageQuery $page = null,
        ?SubscriptionStatus $status = null,
        ?string $checkoutId = null,
    ): Page {
        $query = self::filters(['status' => $status, 'checkoutId' => $checkoutId], $page);

        return $this->api->page('/subscriptions/list', Subscription::class, $query);
    }

    /**
     * Cancela na hora. Irreversível.
     */
    public function cancel(string $id): Subscription
    {
        return new Subscription($this->api->post('/subscriptions/cancel', ['id' => self::id($id)]));
    }

    /**
     * Agenda a troca de plano para a próxima cobrança. Uma nova chamada substitui a troca pendente.
     */
    public function changePlan(string $id, PlanItem ...$items): PlanChange
    {
        if ($items === []) {
            throw new InvalidInputException('Informe ao menos um produto do novo plano.');
        }

        return new PlanChange($this->api->post('/subscriptions/change-plan', [
            'id' => self::id($id),
            'items' => array_map(static fn (PlanItem $item): array => $item->toArray(), array_values($items)),
        ]));
    }

    /**
     * Soma ou estorna unidades de um produto sem ciclo na próxima cobrança. Repetir a chamada soma de novo.
     */
    public function recordUsage(
        string $id,
        string $productId,
        int $units,
        UsageAction $action = UsageAction::Add,
    ): UsageRecord {
        return new UsageRecord($this->api->post('/subscriptions/record-usage', [
            'id' => self::id($id),
            'productId' => self::id($productId),
            'units' => $units,
            'action' => $action->value,
        ]));
    }

    public function getCheckout(
        ?string $id = null,
        ?string $externalId = null,
        ?string $customerId = null,
        ?PaymentMethod $method = null,
    ): Checkout {
        return new Checkout($this->api->get('/subscriptions/checkouts/get', self::lookup(
            ['id' => $id, 'externalId' => $externalId, 'customerId' => $customerId],
            ['method' => $method],
        )));
    }

    /**
     * @return Page<Checkout>
     */
    public function listCheckouts(
        ?PageQuery $page = null,
        ?string $id = null,
        ?string $externalId = null,
        ?CheckoutStatus $status = null,
        ?string $keyword = null,
        ?string $customerId = null,
        ?PaymentMethod $method = null,
    ): Page {
        return $this->api->page('/subscriptions/checkouts/list', Checkout::class, self::filters([
            'id' => $id,
            'externalId' => $externalId,
            'status' => $status,
            'keyword' => $keyword,
            'customerId' => $customerId,
            'method' => $method,
        ], $page));
    }

    /**
     * Exclui o checkout, não a assinatura que ele gerou. Para encerrá-la, use `cancel()`.
     */
    public function deleteCheckout(string $id): Checkout
    {
        return new Checkout($this->api->postById('/subscriptions/checkouts/delete', self::id($id)));
    }
}
