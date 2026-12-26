<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Tipo do checkout: avulso, link de pagamento ou assinatura.
 */
enum CheckoutFrequency: string
{
    case OneTime = 'ONE_TIME';
    case MultiplePayments = 'MULTIPLE_PAYMENTS';
    case Subscription = 'SUBSCRIPTION';
}
