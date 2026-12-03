<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with(['user:id,name,email', 'content:id,title,title_ar'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'pendingCount' => Order::where('status', Order::PENDING)->count(),
            'revenue' => Order::where('status', Order::PAID)->sum('amount'),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load(['user', 'content', 'reviewer'])]);
    }

    public function receipt(Order $order): StreamedResponse
    {
        abort_unless($order->receipt_path && Storage::disk('local')->exists($order->receipt_path), 404);

        return Storage::disk('local')->response($order->receipt_path);
    }

    public function approve(Request $request, Order $order, PaymentManager $payments): RedirectResponse
    {
        abort_unless($order->status === Order::PENDING, 409);
        $payments->approve($order, $request->user(), $request->input('admin_note'));

        return redirect()->route('admin.orders.index')->with('success', __('Order approved and course unlocked.'));
    }

    public function reject(Request $request, Order $order, PaymentManager $payments): RedirectResponse
    {
        abort_unless($order->status === Order::PENDING, 409);
        $request->validate(['admin_note' => ['required', 'string', 'max:500']]);
        $payments->reject($order, $request->user(), $request->input('admin_note'));

        return redirect()->route('admin.orders.index')->with('success', __('Order rejected.'));
    }
}
