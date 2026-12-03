@extends('layouts.app')
@section('title', __('Checkout'))
@section('content')
<x-page-head :title="__('Checkout')" :subtitle="$content->display_title" />
<div class="container-x section" style="padding-top:2rem">
    @if ($errors->any())<div class="alert alert-bad">⚠ <span>{{ $errors->first() }}</span></div>@endif
    @if ($order)<div class="alert alert-info">ℹ {{ __('You already have a pending order for this course. Submitting again will update it.') }} <a style="text-decoration:underline" href="{{ route('orders.show', $order) }}">{{ $order->reference }}</a></div>@endif

    @if (empty($methods))
        <x-empty icon="🛠" :title="__('Payments are not available yet')" :text="__('Please contact us to complete your purchase.')"><a href="{{ route('pages.contact') }}" class="btn btn-primary">{{ __('Contact us') }}</a></x-empty>
    @else
    <div class="course-layout" style="margin-top:0;grid-template-columns:1fr 340px">
        <form method="POST" action="{{ route('checkout.store', $content) }}" enctype="multipart/form-data" class="card card-pad" x-data="{ m: '{{ old('method', array_key_first($methods)) }}' }">
            @csrf
            <h2 class="bold mb-4" style="font-size:1.3rem">1. {{ __('Choose how you pay') }}</h2>
            <div class="stack">
                @foreach ($methods as $key => $m)
                    <label class="opt" :style="m==='{{ $key }}' ? 'border-color:var(--brand-500);background:var(--brand-50)' : ''">
                        <input type="radio" name="method" value="{{ $key }}" x-model="m">
                        <div style="flex:1"><div class="bold">{{ is_rtl() ? $m['label_ar'] : $m['label'] }}</div>
                            <div class="sm muted" x-show="m==='{{ $key }}'" x-cloak>
                                @if ($m['provider'])<div>{{ $m['provider'] }}</div>@endif
                                <div dir="ltr" style="text-align:start" class="code-box mt-1">{{ $m['account'] }}</div>
                                @if ($m['holder'])<div class="mt-1">{{ __('Account holder') }}: {{ $m['holder'] }}</div>@endif
                            </div></div>
                    </label>
                @endforeach
            </div>
            <div class="alert alert-info mt-4">💡 {{ __('Transfer exactly') }} <b>{{ money($content->price) }}</b> {{ __('using the details above, then fill in the form below.') }}</div>

            <h2 class="bold mb-4 mt-6" style="font-size:1.3rem">2. {{ __('Confirm your payment') }}</h2>
            <x-field name="payer_name" :label="__('Name of the sender')" :value="auth()->user()->name" required />
            <x-field name="payer_phone" :label="__('Phone number')" :value="auth()->user()->phone" required dir="ltr" />
            <x-field name="transaction_ref" :label="__('Transaction / reference number')" :hint="__('Enter the number or attach the receipt below (or both).')" dir="ltr" />
            <div class="field"><label class="label" for="receipt">{{ __('Receipt image or PDF') }}</label><input class="input" type="file" id="receipt" name="receipt" accept=".jpg,.jpeg,.png,.pdf">@error('receipt')<div class="err">{{ $message }}</div>@enderror<div class="hint">JPG, PNG, PDF · 4MB</div></div>
            <x-field name="notes" type="textarea" :label="__('Notes (optional)')" rows="3" />
            <button class="btn btn-primary btn-lg" type="submit">{{ __('Submit payment details') }}</button>
        </form>

        <aside class="card buy-card"><div class="card-pad stack">
            @if ($content->cover_url)<img src="{{ $content->cover_url }}" alt="" style="border-radius:12px;aspect-ratio:16/9;object-fit:cover;width:100%">@endif
            <div class="bold" style="font-size:1.1rem">{{ $content->display_title }}</div>
            <hr style="border:0;border-top:1px solid var(--line)">
            <div class="flex between"><span class="muted">{{ __('Total') }}</span><span class="price" style="font-size:1.6rem">{{ money($content->price) }}</span></div>
            <p class="muted sm">🔒 {{ __('Your course opens as soon as our team confirms the payment, usually within a few hours.') }}</p>
            @if (config('payments.support_whatsapp'))<a class="btn btn-ghost btn-block" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D/', '', config('payments.support_whatsapp')) }}">💬 {{ __('Need help? WhatsApp us') }}</a>@endif
        </div></aside>
    </div>
    @endif
</div>
@endsection
