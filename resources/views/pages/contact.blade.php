@extends('layouts.app')
@section('title', __('Contact us'))
@section('content')
<x-page-head :title="__('Contact us')" :subtitle="__('We usually reply within one working day.')" />
<div class="container-x container-narrow section">
    <div class="card card-pad stack">
        <p>{{ __('For support, payment questions, or to publish a course on Mantiq, reach us through:') }}</p>
        @if (config('mantiq.admin_email') || config('mail.from.address'))
            <p>✉ <a class="bold" style="color:var(--brand-600)" href="mailto:{{ config('mantiq.support_email') ?: config('mail.from.address') }}">{{ config('mantiq.support_email') ?: config('mail.from.address') }}</a></p>
        @endif
        @if (config('payments.support_whatsapp'))
            <p>💬 WhatsApp: <a class="bold" style="color:var(--brand-600)" dir="ltr" href="https://wa.me/{{ preg_replace('/\D/', '', config('payments.support_whatsapp')) }}" rel="noopener" target="_blank">{{ config('payments.support_whatsapp') }}</a></p>
        @endif
        <p class="muted sm">{{ __('When asking about a payment, include your order reference.') }}</p>
    </div>
</div>
@endsection
