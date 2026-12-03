@extends('layouts.admin')
@section('title', __('Order') . ' ' . $order->reference)
@section('content')
<div class="grid-2" style="grid-template-columns:1.2fr 1fr;align-items:start">
    <div class="card card-pad stack">
        @include('checkout._status', ['status' => $order->status])
        <div class="flex between"><span class="muted">{{ __('Student') }}</span><b>{{ $order->user?->name }} · <span dir="ltr">{{ $order->user?->email }}</span></b></div>
        <div class="flex between"><span class="muted">{{ __('Course') }}</span><b>{{ $order->content?->display_title }}</b></div>
        <div class="flex between"><span class="muted">{{ __('Amount') }}</span><b>{{ money($order->amount) }}</b></div>
        <div class="flex between"><span class="muted">{{ __('Payment method') }}</span><b>{{ config("payments.methods.{$order->method}.label_ar", $order->method) }} / {{ config("payments.methods.{$order->method}.label", $order->method) }}</b></div>
        <div class="flex between"><span class="muted">{{ __('Name of the sender') }}</span><b>{{ $order->payer_name }}</b></div>
        <div class="flex between"><span class="muted">{{ __('Phone number') }}</span><b dir="ltr">{{ $order->payer_phone }}</b></div>
        <div class="flex between"><span class="muted">{{ __('Transaction / reference number') }}</span><span class="code-box">{{ $order->transaction_ref ?: '—' }}</span></div>
        @if ($order->notes)<div><span class="muted">{{ __('Notes') }}</span><p>{{ $order->notes }}</p></div>@endif
        @if ($order->receipt_path)<a class="btn btn-ghost" target="_blank" href="{{ route('admin.orders.receipt', $order) }}">📎 {{ __('Open receipt') }}</a>@endif
        @if ($order->reviewer)<p class="muted sm">{{ __('Reviewed by') }} {{ $order->reviewer->name }} · {{ $order->admin_note }}</p>@endif
    </div>
    @if ($order->status === 'pending')
    <div class="stack">
        <form method="POST" action="{{ route('admin.orders.approve', $order) }}" class="card card-pad">@csrf
            <b>✅ {{ __('Approve & unlock course') }}</b>
            <textarea class="textarea mt-2" name="admin_note" rows="2" placeholder="{{ __('Internal note (optional)') }}"></textarea>
            <button class="btn btn-ok btn-block mt-3">{{ __('Approve') }}</button>
        </form>
        <form method="POST" action="{{ route('admin.orders.reject', $order) }}" class="card card-pad">@csrf
            <b>❌ {{ __('Reject') }}</b>
            <textarea class="textarea mt-2" name="admin_note" rows="2" placeholder="{{ __('Reason shown to the student') }}" required></textarea>
            <button class="btn btn-danger btn-block mt-3">{{ __('Reject') }}</button>
        </form>
    </div>
    @endif
</div>
@endsection
