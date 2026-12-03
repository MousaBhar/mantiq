<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Order;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request, Content $content, PaymentManager $payments): View|RedirectResponse
    {
        $this->assertPurchasable($content);

        if ($request->user()->courseEnrollments()->where('content_id', $content->id)->exists()) {
            return redirect()->route('learning.show', $content)
                ->with('success', __('You are already enrolled in this course.'));
        }

        return view('checkout.show', [
            'content' => $content->load('category'),
            'methods' => $payments->availableMethods(),
            'order' => Order::where('user_id', $request->user()->id)
                ->where('content_id', $content->id)
                ->where('status', Order::PENDING)
                ->first(),
        ]);
    }

    public function store(Request $request, Content $content, PaymentManager $payments): RedirectResponse
    {
        $this->assertPurchasable($content);

        $methods = array_keys($payments->availableMethods());
        abort_if($methods === [], 503, 'No payment method is configured.');

        $data = $request->validate([
            'method' => ['required', Rule::in($methods)],
            'payer_name' => ['required', 'string', 'max:120'],
            'payer_phone' => ['required', 'string', 'max:40'],
            'transaction_ref' => ['nullable', 'string', 'max:120'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        abort_if(
            $request->user()->courseEnrollments()->where('content_id', $content->id)->exists(),
            409
        );

        if (empty($data['transaction_ref']) && ! $request->hasFile('receipt')) {
            return back()->withInput()->withErrors([
                'transaction_ref' => __('Enter the transaction number or attach the receipt.'),
            ]);
        }

        $data['receipt_path'] = $request->hasFile('receipt')
            ? $request->file('receipt')->store('receipts', 'local')
            : null;

        $order = $payments->createOrder($request->user(), $content, $data['method'], $data);

        return redirect()->route('orders.show', $order)
            ->with('success', __('Payment details received. We will review and activate your course shortly.'));
    }

    public function orders(Request $request): View
    {
        return view('checkout.orders', [
            'orders' => $request->user()->orders()->with('content')->latest()->paginate(15),
        ]);
    }

    public function order(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('checkout.order', ['order' => $order->load('content')]);
    }

    private function assertPurchasable(Content $content): void
    {
        abort_unless(
            $content->type === 'course' && $content->status === 'published' && ! $content->is_free,
            404
        );
    }
}
