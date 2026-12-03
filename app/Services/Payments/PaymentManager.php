<?php

namespace App\Services\Payments;

use App\Models\Content;
use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderStatusChanged;
use App\Services\Payments\Contracts\PaymentGateway;
use App\Services\Payments\Drivers\ManualGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentManager
{
    public function gateway(): PaymentGateway
    {
        return match (config('payments.driver')) {
            // 'myprovider' => new MyProviderGateway(),   <- register new gateways here
            default => new ManualGateway(),
        };
    }

    /** Payment methods that are configured and therefore offered at checkout. */
    public function availableMethods(): array
    {
        return collect(config('payments.methods'))
            ->filter(fn ($m) => filled($m['account']))
            ->all();
    }

    public function createOrder(User $user, Content $content, string $method, array $data): Order
    {
        // Re-use an open order for the same course instead of piling up duplicates.
        $order = Order::where('user_id', $user->id)
            ->where('content_id', $content->id)
            ->where('status', Order::PENDING)
            ->first();

        $payload = [
            'amount' => $content->price,
            'currency' => config('payments.currency'),
            'method' => $method,
            'payer_name' => $data['payer_name'] ?? $user->name,
            'payer_phone' => $data['payer_phone'] ?? null,
            'transaction_ref' => $data['transaction_ref'] ?? null,
            'receipt_path' => $data['receipt_path'] ?? ($order?->receipt_path),
            'notes' => $data['notes'] ?? null,
        ];

        return $order
            ? tap($order)->update($payload)
            : Order::create($payload + [
                'reference' => $this->newReference(),
                'user_id' => $user->id,
                'content_id' => $content->id,
                'status' => Order::PENDING,
            ]);
    }

    public function approve(Order $order, User $admin, ?string $note = null): Order
    {
        DB::transaction(function () use ($order, $admin, $note) {
            $order->update([
                'status' => Order::PAID,
                'paid_at' => now(),
                'reviewed_by' => $admin->id,
                'admin_note' => $note,
            ]);

            $order->user->courseEnrollments()->firstOrCreate(
                ['content_id' => $order->content_id],
                ['enrolled_at' => now()]
            );
        });

        $order->load(['user', 'content'])->user->notify(new OrderStatusChanged($order));

        return $order;
    }

    public function reject(Order $order, User $admin, ?string $note = null): Order
    {
        $order->update([
            'status' => Order::REJECTED,
            'reviewed_by' => $admin->id,
            'admin_note' => $note,
        ]);

        $order->load(['user', 'content'])->user->notify(new OrderStatusChanged($order));

        return $order;
    }

    private function newReference(): string
    {
        do {
            $ref = 'ORD-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        } while (Order::where('reference', $ref)->exists());

        return $ref;
    }
}
