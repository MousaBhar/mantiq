@extends('layouts.app')
@section('title', $content->display_title)
@section('description', \Illuminate\Support\Str::limit(strip_tags((string) $content->display_description), 150))
@section('content')
@php
    $firstLesson = $content->lessons->first();
    $nextLesson = $content->lessons->first(fn ($l) => ! $completedLessonIds->contains($l->id)) ?? $firstLesson;
    $preview = $content->lessons->first(fn ($l) => $l->is_preview && $l->embed_url);
    $previewEmbed = $preview?->embed_url;
@endphp
<section class="page-head" style="padding-bottom:5.5rem">
    <div class="container-x">
        <div class="crumbs"><a href="{{ route('home') }}">{{ __('Home') }}</a> / <a href="{{ route('learning.index', $content->track ?? 'tech') }}">{{ $content->track === 'business' ? __('Business') : __('Tech') }}</a></div>
        @if ($content->category)<span class="badge" style="background:rgb(255 255 255 / .15);color:#fde68a">{{ $content->category->display_name }}</span>@endif
        <h1 style="margin-top:.6rem;max-width:44rem">{{ $content->display_title }}</h1>
        <div class="flex wrap gap-4 mt-3" style="color:#c7d2fe">
            @if ($content->instructor)<span>🧑‍🏫 {{ $content->instructor->name }}</span>@endif
            <span>📖 {{ $totalLessons }} {{ __('lessons') }}</span>
            @if ($content->duration_minutes)<span>⏱ {{ $content->duration_minutes }} {{ __('min') }}</span>@endif
            @if ($content->level)<span>📶 {{ __(ucfirst($content->level)) }}</span>@endif
            <span>🎓 {{ __('Certificate included') }}</span>
        </div>
    </div>
</section>

<div class="container-x">
    <div class="course-layout">
        <div class="stack" style="min-width:0">
            @if ($previewEmbed && ! $canView)
                <div class="player"><iframe src="{{ $previewEmbed }}" title="{{ $preview->display_title }}" allow="encrypted-media; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
            @elseif ($content->cover_url)
                <div class="card" style="overflow:hidden"><img src="{{ $content->cover_url }}" alt="" style="width:100%;aspect-ratio:16/9;object-fit:cover"></div>
            @endif

            @if ($content->display_description)
                <div class="card card-pad"><h2 class="bold mb-2" style="font-size:1.3rem">{{ __('About this course') }}</h2><div class="prose">{!! nl2br(e($content->display_description)) !!}</div></div>
            @endif

            <div class="card card-pad">
                <div class="flex between items-center mb-4"><h2 class="bold" style="font-size:1.3rem">{{ __('Course content') }}</h2><span class="muted sm">{{ $totalLessons }} {{ __('lessons') }}</span></div>
                <div class="stack">
                    @forelse ($content->lessons as $i => $lesson)
                        @php $open = $canView || ($lesson->is_preview && auth()->check()); $done = $completedLessonIds->contains($lesson->id); @endphp
                        @if ($open)<a href="{{ route('learning.lessons.show', $lesson) }}" class="lesson-row {{ $done ? 'done' : '' }}">@else<div class="lesson-row {{ $done ? 'done' : '' }}">@endif
                            <span class="lesson-num">{{ $done ? '✓' : $i + 1 }}</span>
                            <div style="flex:1;min-width:0"><div class="bold">{{ $lesson->display_title }}</div>
                                @if ($lesson->duration_minutes)<div class="muted sm">⏱ {{ $lesson->duration_minutes }} {{ __('min') }}</div>@endif</div>
                            @if ($lesson->is_preview)<span class="badge badge-ok">{{ __('Free preview') }}</span>@endif
                            @unless ($open)<span class="muted">🔒</span>@endunless
                        @if ($open)</a>@else</div>@endif
                    @empty
                        <p class="muted">{{ __('Lessons are coming soon.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <aside class="card buy-card">
            <div class="card-pad stack">
                @if ($canView)
                    <div class="flex between"><b>{{ __('Your progress') }}</b><b style="color:var(--brand-600)">{{ $progressPercentage }}%</b></div>
                    <div class="progress"><span style="width:{{ $progressPercentage }}%"></span></div>
                    <div class="muted sm">{{ $completedLessons }} / {{ $totalLessons }} {{ __('lessons') }}</div>
                    @if ($nextLesson)<a href="{{ route('learning.lessons.show', $nextLesson) }}" class="btn btn-primary btn-lg btn-block">{{ $completedLessons ? __('Continue') : __('Start learning') }}</a>@endif
                    @if ($certificate)
                        <a href="{{ route('certificates.show', $certificate) }}" class="btn btn-accent btn-block">🎓 {{ __('View your certificate') }}</a>
                    @else
                        <p class="muted sm">🎓 {{ __('Complete every lesson to earn your certificate automatically.') }}</p>
                    @endif
                @else
                    <div class="price {{ $content->is_free ? 'free' : '' }}" style="font-size:2rem">{{ money($content->price) }}</div>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-block" onclick="">{{ __('Log in to enroll') }}</a>
                        <a href="{{ route('register') }}" class="btn btn-ghost btn-block">{{ __('Create free account') }}</a>
                    @else
                        @if ($content->is_free)
                            <form method="POST" action="{{ route('learning.enroll', $content) }}">@csrf<button class="btn btn-primary btn-lg btn-block">{{ __('Enroll for free') }}</button></form>
                        @else
                            <a href="{{ route('checkout.show', $content) }}" class="btn btn-primary btn-lg btn-block">🛒 {{ __('Buy this course') }}</a>
                            <p class="muted sm center">{{ __('Pay by bank transfer or e-wallet. Access opens once payment is confirmed.') }}</p>
                        @endif
                    @endguest
                @endif
                <hr style="border:0;border-top:1px solid var(--line)">
                <ul class="stack sm" style="color:var(--ink-2)">
                    <li>🎬 {{ __('Video lessons with notes') }}</li>
                    <li>🧠 {{ __('Quiz after each lesson') }}</li>
                    <li>🔁 {{ __('Spaced review reminders') }}</li>
                    <li>🎓 {{ __('Verified PDF certificate') }}</li>
                    <li>📱 {{ __('Learn on any device') }}</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
