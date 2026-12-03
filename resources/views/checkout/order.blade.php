@extends('layouts.app')
@section('title', __('Order') . ' ' . $order->reference)
@section('content')
<x-page-head :title="__('Order') . ' ' . $order->reference" />
<div class="container-x container-narrow section" style="padding-top:2rem">
    <div class="card card-pad stack">
        <div class="flex between items-center">@include('checkout._status', ['status' => $order->status])<span class="muted sm">{{ $order->created_at->translatedFormat('j F Y, H:i') }}</span></div>
        <div class="flex between"><span class="muted">{{ __('Course') }}</span><b>{{ $order->content?->display_title }}</b></div>
        <div class="flex between"><span class="muted">{{ __('Amount') }}</span><b>{{ money($order->amount) }}</b></div>
        <div class="flex between"><span class="muted">{{ __('Payment method') }}</span><b>{{ is_rtl() ? config("payments.methods.{$order->method}.label_ar", $order->method) : config("payments.methods.{$order->method}.label", $order->method) }}</b></div>
        @if ($order->transaction_ref)<div class="flex between"><span class="muted">{{ __('Transaction / reference number') }}</span><span class="code-box">{{ $order->transaction_ref }}</span></div>@endif
        @if ($order->status === 'pending')<div class="alert alert-info" style="margin:0">⏳ {{ __('We are reviewing your payment. You will get a notification as soon as it is confirmed.') }}</div>@endif
        @if ($order->status === 'rejected')<div class="alert alert-bad" style="margin:0">⚠ {{ $order->admin_note }}</div><a class="btn btn-primary" href="{{ route('checkout.show', $order->content_id) }}">{{ __('Submit new payment details') }}</a>@endif
        @if ($order->status === 'paid')<a class="btn btn-primary btn-lg" href="{{ route('learning.show', $order->content_id) }}">{{ __('Start learning') }}</a>@endif
    </div>
</div>
@endsection
