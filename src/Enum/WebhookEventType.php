<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Enum;

/**
 * Eventos de webhook da API v2.
 */
enum WebhookEventType: string
{
    case CheckoutCompleted = 'checkout.completed';
    case CheckoutRefunded = 'checkout.refunded';
    case CheckoutDisputed = 'checkout.disputed';
    case CheckoutLost = 'checkout.lost';
    case TransparentCompleted = 'transparent.completed';
    case TransparentRefunded = 'transparent.refunded';
    case TransparentDisputed = 'transparent.disputed';
    case TransparentLost = 'transparent.lost';
    case SubscriptionCompleted = 'subscription.completed';
    case SubscriptionTrialStarted = 'subscription.trial_started';
    case SubscriptionRenewed = 'subscription.renewed';
    case SubscriptionPaymentFailed = 'subscription.payment_failed';
    case SubscriptionPlanChanged = 'subscription.plan_changed';
    case SubscriptionCancelled = 'subscription.cancelled';
    case PayoutCompleted = 'payout.completed';
    case PayoutFailed = 'payout.failed';
    case TransferCompleted = 'transfer.completed';
    case TransferFailed = 'transfer.failed';
    case PixKeyReceived = 'pix_key.received';
    case PixKeyRefunded = 'pix_key.refunded';
}
