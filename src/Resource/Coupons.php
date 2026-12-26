<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Enum\CouponStatus;
use OlverTech\AbacatePay\Model\Coupon;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\CreateCoupon;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Cupons de desconto. O `id` de um cupom é o código dele.
 */
final readonly class Coupons extends Resource
{
    /**
     * Se o código já existe, a API devolve o cupom existente e ignora os valores novos.
     */
    public function create(CreateCoupon $coupon): Coupon
    {
        return new Coupon($this->api->post('/coupons/create', $coupon->toArray(), idempotent: true));
    }

    public function get(string $id, ?CouponStatus $status = null): Coupon
    {
        return new Coupon($this->api->get('/coupons/get', self::lookup(['id' => $id], ['status' => $status])));
    }

    /**
     * @return Page<Coupon>
     */
    public function list(?PageQuery $page = null, ?string $id = null, ?CouponStatus $status = null): Page
    {
        $query = self::filters(['id' => $id, 'status' => $status], $page);

        return $this->api->page('/coupons/list', Coupon::class, $query);
    }

    /**
     * Alterna entre ativo e desativado. Repetir a chamada desfaz a anterior.
     */
    public function toggle(string $id): Coupon
    {
        return new Coupon($this->api->post('/coupons/toggle', ['id' => self::id($id)]));
    }

    /**
     * Irreversível.
     */
    public function delete(string $id): Coupon
    {
        return new Coupon($this->api->postById('/coupons/delete', self::id($id)));
    }
}
