@extends('layouts.app')
@section('title', __('My Certificates'))
@section('content')
<x-page-head :title="__('My Certificates')" :subtitle="__('Download them as PDF — each one carries a QR code anyone can scan to verify.')" />
<div class="container-x section" style="padding-top:2rem">
    @if ($certificates->isEmpty())
        <x-empty icon="🎓" :title="__('No certificates yet')" :text="__('Finish every lesson of a course and your certificate is issued automatically.')">
            <a class="btn btn-primary" href="{{ route('dashboard') }}">{{ __('My learning') }}</a>
        </x-empty>
    @else
        <div class="grid-cards">
            @foreach ($certificates as $c)
                <div class="card card-pad" style="background:linear-gradient(135deg,#fffdf7,#fff);border-color:#e8c96a">
                    <div style="font-size:2.2rem">🎓</div>
                    <div class="bold mt-2" style="font-size:1.15rem">{{ $c->display_course }}</div>
                    <div class="muted sm mt-1">{{ __('Issued on') }} {{ $c->issued_at?->translatedFormat('j F Y') }}</div>
                    <div class="mt-3"><span class="code-box">{{ $c->code }}</span></div>
                    <div class="flex gap-2 wrap mt-4">
                        <a class="btn btn-primary btn-sm" href="{{ route('certificates.show', $c) }}">{{ __('View') }}</a>
                        <a class="btn btn-ghost btn-sm" href="{{ route('certificates.pdf', $c) }}">⬇ PDF</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
