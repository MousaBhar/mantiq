@extends('layouts.app')
@section('title', __('Certificate'))
@section('content')
@php $title = $certificate->display_course; @endphp
<div class="container-x section" style="padding-top:2rem;max-width:900px">
    <div class="flex between items-center wrap gap-3 mb-6 no-print">
        <a class="muted sm" href="{{ route('certificates.index') }}">← {{ __('My Certificates') }}</a>
        <div class="flex gap-2 wrap">
            <a class="btn btn-primary" href="{{ route('certificates.pdf', [$certificate, 'lang' => 'ar']) }}">⬇ PDF — العربية</a>
            <a class="btn btn-primary" href="{{ route('certificates.pdf', [$certificate, 'lang' => 'en']) }}">⬇ PDF — English</a>
            <button class="btn btn-ghost" onclick="window.print()">🖨 {{ __('Print') }}</button>
        </div>
    </div>

    <div class="cert">
        <div class="logo" style="justify-content:center;margin-bottom:1rem"><span class="logo-mark">{{ is_rtl() ? 'م' : 'M' }}</span> {{ __('Mantiq') }}</div>
        <h2>{{ __('Certificate of Completion') }}</h2>
        <p class="muted mt-2">{{ __('This certificate is proudly presented to') }}</p>
        <div class="name">{{ $certificate->recipient }}</div>
        <p class="muted">{{ __('for successfully completing all lessons of the course') }}</p>
        <div class="course mt-2">{{ $title }}</div>
        <div class="cert-foot">
            <div>
                <div class="muted sm">{{ __('Issued on') }}</div>
                <div class="bold">{{ $certificate->issued_at?->translatedFormat('j F Y') }}</div>
                <div class="muted sm mt-3">{{ __('Certificate code') }}</div>
                <span class="code-box">{{ $certificate->code }}</span>
            </div>
            <div class="center">
                <div class="qr" style="background:#fff;padding:6px;border:1px solid #e8c96a;border-radius:10px">{!! \App\Support\Qr::svg($certificate->verifyUrl(), 120, 0) !!}</div>
                <div class="muted sm mt-1">{{ __('Scan to verify') }}</div>
            </div>
        </div>
    </div>

    <div class="card card-pad mt-6 no-print">
        <b>{{ __('Verification link') }}</b>
        <div class="flex gap-2 mt-2 wrap"><input class="input" style="flex:1;min-width:220px;direction:ltr" readonly value="{{ $certificate->verifyUrl() }}" onclick="this.select()"><button class="btn btn-ghost" data-copy="{{ $certificate->verifyUrl() }}" data-copied="✓">{{ __('Copy') }}</button></div>
    </div>
</div>
@endsection
