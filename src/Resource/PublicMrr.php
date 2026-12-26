<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use DateTimeInterface;
use OlverTech\AbacatePay\Model\Data;
use OlverTech\AbacatePay\Model\MerchantInfo;
use OlverTech\AbacatePay\Model\Mrr;
use OlverTech\AbacatePay\Model\Revenue;

/**
 * Métricas públicas de receita, sempre de produção. Valores em centavos.
 */
final readonly class PublicMrr extends Resource
{
    public function merchantInfo(): MerchantInfo
    {
        return new MerchantInfo($this->api->get('/public-mrr/merchant-info'));
    }

    public function mrr(): Mrr
    {
        return new Mrr($this->api->get('/public-mrr/mrr'));
    }

    /**
     * MRR no fim de cada dia, com a data (`YYYY-MM-DD`) como chave. Até 366 dias.
     *
     * @return array<string, int>
     */
    public function mrrByDay(DateTimeInterface $start, DateTimeInterface $end): array
    {
        $days = new Data($this->api->get('/public-mrr/mrr-by-day', self::period($start, $end)));
        $mrr = [];

        foreach ($days->keys() as $day) {
            $mrr[$day] = (new Data($days->map($day)))->int('mrr') ?? 0;
        }

        return $mrr;
    }

    /**
     * Receita do período, de pelo menos dois dias.
     */
    public function revenue(DateTimeInterface $start, DateTimeInterface $end): Revenue
    {
        return new Revenue($this->api->get('/public-mrr/revenue', self::period($start, $end)));
    }

    /**
     * @return array<string, string>
     */
    private static function period(DateTimeInterface $start, DateTimeInterface $end): array
    {
        return ['startDate' => $start->format('Y-m-d'), 'endDate' => $end->format('Y-m-d')];
    }
}
