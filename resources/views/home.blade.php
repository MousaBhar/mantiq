@extends('layouts.app')
@section('title', __('Learn technology & business'))
@section('content')
<section class="hero">
    <div class="container-x hero-inner">
        <div>
            <span class="badge" style="background:rgb(255 255 255 / .14);color:#fde68a">✨ {{ __('Arabic & English learning platform') }}</span>
            <h1 style="margin-top:1rem">{!! __('Learn with logic, <em>earn certificates</em> you can verify') !!}</h1>
            <p class="lead">{{ __('Practical courses in technology and business, short quizzes after every lesson, spaced review so you never forget, and a QR-verified certificate when you finish.') }}</p>
            <div class="flex gap-3 wrap">
                <a href="{{ route('learning.index', 'tech') }}" class="btn btn-accent btn-lg">{{ __('Browse courses') }}</a>
                @guest<a href="{{ route('register') }}" class="btn btn-lg" style="background:rgb(255 255 255 / .12);color:#fff;border-color:rgb(255 255 255 / .25)">{{ __('Create free account') }}</a>@endguest
                @auth<a href="{{ route('dashboard') }}" class="btn btn-lg" style="background:rgb(255 255 255 / .12);color:#fff;border-color:rgb(255 255 255 / .25)">{{ __('My learning') }}</a>@endauth
            </div>
            <div class="stat-row">
                <div class="stat"><b>{{ $stats['courses'] }}+</b><span>{{ __('Courses') }}</span></div>
                <div class="stat"><b>{{ $stats['lessons'] }}+</b><span>{{ __('Lessons') }}</span></div>
                <div class="stat"><b>{{ $stats['learners'] }}+</b><span>{{ __('Learners') }}</span></div>
            </div>
        </div>
        <div class="hero-card">
            <div style="display:flex;gap:.8rem;align-items:center;margin-bottom:1rem">
                <span class="logo-mark" style="width:46px;height:46px">🎓</span>
                <div><div class="bold">{{ __('Certificate of Completion') }}</div><div style="color:#a5b4fc;font-size:.85rem">MNQ-A7K2-9XQP</div></div>
            </div>
            <div style="background:#fffdf7;color:#0f172a;border-radius:16px;padding:1.2rem;border:2px solid #d4a017;text-align:center">
                <div style="color:#7c5a00;font-weight:800">{{ __('Certificate of Completion') }}</div>
                <div style="font-weight:800;font-size:1.3rem;margin:.4rem 0">{{ __('Your name here') }}</div>
                <div class="sm muted">{{ __('has successfully completed all lessons of') }}</div>
                <div style="font-weight:700;color:var(--brand-700);margin-top:.3rem">{{ __('Your course') }}</div>
                <div style="display:flex;justify-content:center;margin-top:.8rem">
                    <div class="qr" style="background:#fff;padding:4px;border-radius:8px;border:1px solid #e2e8f0">{!! \App\Support\Qr::svg(url('/verify/MNQ-A7K2-9XQP'), 86, 0) !!}</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container-x">
    <section class="section">
        <div class="grid-3">
            @foreach ([
                ['🎬', __('Video lessons'), __('Clear video lessons with written notes you can read in Arabic or English.')],
                ['🧠', __('Quizzes & spaced review'), __('Test yourself after every lesson and revisit it at the right time so it sticks.')],
                ['🎓', __('Verified certificates'), __('Finish a course and download a PDF certificate with a QR code and barcode anyone can verify.')],
                ['✨', __('AI mentor'), __('Ask questions about any lesson and get course recommendations instantly.')],
                ['📱', __('Works on every device'), __('Install it on your phone like an app and keep learning, even on a slow connection.')],
                ['💳', __('Local payment options'), __('Pay by bank transfer or Palestinian e-wallets and get access as soon as it is confirmed.')],
            ] as [$ico, $t, $d])
                <div class="card card-pad"><div class="feature-ico">{{ $ico }}</div><h3 class="bold" style="font-size:1.15rem">{{ $t }}</h3><p class="muted mt-2">{{ $d }}</p></div>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div><span class="eyebrow">{{ __('Featured') }}</span><h2>{{ __('Popular courses') }}</h2><p>{{ __('Hand-picked courses to get you started.') }}</p></div>
            <a href="{{ route('learning.index', 'tech') }}" class="btn btn-ghost">{{ __('See all courses') }} →</a>
        </div>
        @if ($featured->isEmpty())
            <x-empty icon="📚" :title="__('Courses are coming soon')" />
        @else
            <div class="grid-cards">@foreach ($featured as $c)<x-course-card :content="$c" />@endforeach</div>
        @endif
    </section>

    <section class="section">
        <div class="grid-2">
            <div class="card card-pad" style="background:linear-gradient(135deg,#eef2ff,#fff)">
                <span class="eyebrow">{{ __('Tech track') }}</span>
                <h3 class="bold" style="font-size:1.4rem">💻 {{ __('Technology') }}</h3>
                <div class="flex wrap gap-2 mt-4">@foreach ($techCategories as $cat)<span class="chip">{{ $cat->display_name }}</span>@endforeach</div>
                <a href="{{ route('learning.index', 'tech') }}" class="btn btn-primary mt-6">{{ __('Explore the tech track') }}</a>
            </div>
            <div class="card card-pad" style="background:linear-gradient(135deg,#fffbeb,#fff)">
                <span class="eyebrow" style="color:#b45309">{{ __('Business track') }}</span>
                <h3 class="bold" style="font-size:1.4rem">💼 {{ __('Business') }}</h3>
                <div class="flex wrap gap-2 mt-4">@foreach ($businessCategories as $cat)<span class="chip">{{ $cat->display_name }}</span>@endforeach</div>
                <a href="{{ route('learning.index', 'business') }}" class="btn btn-accent mt-6">{{ __('Explore the business track') }}</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="card card-pad center" style="background:linear-gradient(135deg,#1e1b4b,#4338ca);color:#fff;padding:3rem 1.5rem">
            <h2 style="font-size:2rem;font-weight:800">{{ __('Ready to start learning?') }}</h2>
            <p style="color:#c7d2fe;margin:.6rem 0 1.5rem">{{ __('Join for free and enroll in your first course today.') }}</p>
            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-accent btn-lg">{{ auth()->check() ? __('Go to my learning') : __('Create free account') }}</a>
        </div>
    </section>
</div>
@endsection
