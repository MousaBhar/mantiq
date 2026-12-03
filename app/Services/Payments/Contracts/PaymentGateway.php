<?php

namespace App\Services\Payments\Contracts;

use App\Models\Order;

/**
 * Implement this interface to connect an online gateway (card / wallet API
 * of your payment provider) and register it in PaymentManager::gateway().
 */
interface PaymentGateway
{
    /**
     * Start the payment. Return a URL to redirect the student to (hosted
     * checkout) or null when the order is confirmed manually.
     */
    public function initiate(Order $order): ?string;

    /** Whether a successful payment is confirmed automatically (no admin review). */
    public function confirmsAutomatically(): bool;
}
