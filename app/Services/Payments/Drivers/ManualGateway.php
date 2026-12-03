<?php

namespace App\Services\Payments\Drivers;

use App\Models\Order;
use App\Services\Payments\Contracts\PaymentGateway;

class ManualGateway implements PaymentGateway
{
    public function initiate(Order $order): ?string
    {
        return null; // nothing to redirect to: the admin reviews the transfer
    }

    public function confirmsAutomatically(): bool
    {
        return false;
    }
}
