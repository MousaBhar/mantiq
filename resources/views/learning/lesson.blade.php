@extends('layouts.app')
@section('title', $lesson->display_title)
@section('content')
@php $embed = $lesson->embed_url; $content = $lesson->content; @endphp
<div class="container-x" style="padding-top:1.5rem">
    <div class="crumbs" style="color:var(--muted)">
        <a href="{{ route('home') }}">{{ __('Home') }}</a> /
        <a href="{{ route('learning.show', $content) }}" style="color:var(--brand-600)">{{ $content->display_title }}</a>
        @if ($lessonNumber) / <span>{{ __('Lesson') }} {{ $lessonNumber }}/{{ $lessonTotal }}</span>@endif
    </div>

    <div class="flex between items-center wrap gap-3 mb-4">
        <h1 style="font-size:1.8rem;font-weight:800;line-height:1.35">{{ $lesson->display_title }}</h1>
        @if ($isCompleted)<span class="badge badge-ok" style="font-size:.9rem">✓ {{ __('Completed') }}</span>@endif
    </div>

    <div class="course-layout" style="margin-top:0;grid-template-columns:1fr 320px">
        <div class="stack" style="min-width:0">
            @if ($embed)
                <div class="player">
                    <iframe src="{{ $embed }}" title="{{ $lesson->display_title }}" loading="lazy"
                            allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen
                            referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
                @if ($lesson->video_url)
                    <p class="muted sm">{{ __("Video not playing?") }} <a href="{{ $lesson->video_url }}" target="_blank" rel="noopener noreferrer" style="color:var(--brand-600);text-decoration:underline">{{ __('Watch it on the original site') }} ↗</a></p>
                @endif
            @endif

            @if ($lesson->display_description)
                <div class="card card-pad"><div class="prose">{!! nl2br(e($lesson->display_description)) !!}</div></div>
            @endif
            @if ($lesson->body_html)
                <div class="card card-pad"><div class="prose">{!! $lesson->body_html !!}</div></div>
            @endif
            @if (! $embed && ! $lesson->body_html && ! $lesson->display_description)
                <x-empty icon="📝" :title="__('Lesson content is coming soon')" />
            @endif

            <div class="flex between wrap gap-3">
                @if ($previousLesson)<a class="btn btn-ghost" href="{{ route('learning.lessons.show', $previousLesson) }}">{{ is_rtl() ? '→' : '←' }} {{ __('Previous') }}</a>@else<span></span>@endif
                @if ($nextLesson)<a class="btn btn-ghost" href="{{ route('learning.lessons.show', $nextLesson) }}">{{ __('Next') }} {{ is_rtl() ? '←' : '→' }}</a>@endif
            </div>
        </div>

        <aside class="stack">
            <div class="card card-pad stack">
                @if ($canComplete)
                    @unless ($isCompleted)
                        <form method="POST" action="{{ route('learning.lessons.complete', $lesson) }}">@csrf
                            <button class="btn btn-primary btn-lg btn-block" type="submit">✓ {{ __('Mark as completed') }}</button>
                        </form>
                    @else
                        <div class="alert alert-ok" style="margin:0">✓ {{ __('You completed this lesson.') }}</div>
                    @endunless
                @else
                    <div class="alert alert-info" style="margin:0">🔒 {{ __('This is a free preview. Enroll to unlock the full course.') }}</div>
                    <a href="{{ route('learning.show', $content) }}" class="btn btn-primary btn-block">{{ __('View course') }}</a>
                @endif
                @if ($hasQuiz)
                    <a href="{{ route('quiz.show', $lesson) }}" class="btn btn-accent btn-block">🧠 {{ __('Take the quiz') }}</a>
                @endif
                <a href="{{ route('assistant.index', ['lesson' => $lesson->id]) }}" class="btn btn-ghost btn-block">✨ {{ __('Ask the AI mentor') }}</a>
            </div>
            <div class="card card-pad">
                <b class="mb-2" style="display:block">{{ __('Course content') }}</b>
                <div class="stack">
                    @foreach ($content->lessons()->orderBy('sort_order')->get() as $i => $l)
                        <a href="{{ route('learning.lessons.show', $l) }}" class="lesson-row {{ $l->id === $lesson->id ? '' : '' }}" style="{{ $l->id === $lesson->id ? 'border-color:var(--brand-500);background:var(--brand-50)' : '' }}">
                            <span class="lesson-num">{{ $i + 1 }}</span><span class="sm bold">{{ $l->display_title }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
