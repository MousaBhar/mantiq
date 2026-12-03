<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    public function __construct(private Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $paid = $this->order->status === Order::PAID;

        return [
            'title' => $paid ? 'Payment approved' : 'Payment rejected',
            'message' => $this->order->content->title,
            'url' => $paid
                ? route('learning.show', $this->order->content_id, false)
                : route('orders.show', $this->order, false),
        ];
    }
}
