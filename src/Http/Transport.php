<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Http;

use OlverTech\AbacatePay\Exception\NetworkException;

/**
 * Cliente HTTP usado pelo SDK. Não pode seguir redirecionamentos nem lançar exceção por status de erro.
 */
interface Transport
{
    /**
     * @throws NetworkException quando não há resposta
     */
    public function send(Request $request): Response;
}
