@extends('layouts.app')
@section('title', __('Certificate verification'))
@section('content')
<x-page-head :title="__('Certificate verification')" />
<div class="container-x container-narrow section" style="padding-top:2rem">
    @if ($certificate)
        <div class="card card-pad center" style="border-color:var(--ok)">
            <div style="font-size:3.5rem">✅</div>
            <h2 class="bold" style="font-size:1.6rem;color:var(--ok)">{{ __('This certificate is valid') }}</h2>
            <div class="stack mt-6" style="text-align:start;max-width:420px;margin-inline:auto">
                <div class="flex between gap-4"><span class="muted">{{ __('Awarded to') }}</span><b>{{ $certificate->recipient }}</b></div>
                <div class="flex between gap-4"><span class="muted">{{ __('Course') }}</span><b>{{ $certificate->display_course }}</b></div>
                <div class="flex between gap-4"><span class="muted">{{ __('Issued on') }}</span><b>{{ $certificate->issued_at?->translatedFormat('j F Y') }}</b></div>
                <div class="flex between gap-4"><span class="muted">{{ __('Certificate code') }}</span><span class="code-box">{{ $certificate->code }}</span></div>
            </div>
        </div>
    @else
        <div class="card card-pad center" style="border-color:var(--bad)">
            <div style="font-size:3.5rem">❌</div>
            <h2 class="bold" style="font-size:1.5rem;color:var(--bad)">{{ __('Certificate not found') }}</h2>
            <p class="muted mt-2">{{ __('We could not find a certificate with this code. Check the code and try again.') }}</p>
            <a href="{{ route('certificates.lookup') }}" class="btn btn-primary mt-4">{{ __('Try another code') }}</a>
        </div>
    @endif
</div>
@endsection
