@extends('layouts.app')
@section('title', __('My learning'))
@section('content')
<x-page-head :title="__('Welcome back') . ', ' . strtok($user->name, ' ')" :subtitle="__('Pick up where you left off.')" />
<div class="container-x" style="margin-top:-1.6rem;position:relative;z-index:2">
    <div class="grid-cards" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr))">
        <a href="{{ route('certificates.index') }}" class="card card-pad card-hover"><div class="feature-ico" style="margin-bottom:.5rem">🎓</div><b style="font-size:1.8rem">{{ $certificatesCount }}</b><div class="muted">{{ __('My Certificates') }}</div></a>
        <a href="{{ route('review.index') }}" class="card card-pad card-hover"><div class="feature-ico" style="margin-bottom:.5rem">🔁</div><b style="font-size:1.8rem">{{ $reviewsDue }}</b><div class="muted">{{ __('Reviews due today') }}</div></a>
        <a href="{{ route('notifications.index') }}" class="card card-pad card-hover"><div class="feature-ico" style="margin-bottom:.5rem">🔔</div><b style="font-size:1.8rem">{{ $unreadNotifications }}</b><div class="muted">{{ __('Unread notifications') }}</div></a>
        <a href="{{ route('assistant.index') }}" class="card card-pad card-hover"><div class="feature-ico" style="margin-bottom:.5rem">✨</div><b style="font-size:1.1rem;display:block;margin-top:.4rem">{{ __('AI Mentor') }}</b><div class="muted">{{ __('Ask about any lesson or get a course recommendation.') }}</div></a>
    </div>

    <section class="section" style="padding-top:2.5rem">
        <div class="section-head"><div><h2>{{ __('Continue Learning') }}</h2></div></div>
        @if ($continueLearning->isEmpty())
            <x-empty icon="🚀" :title="__('You have not enrolled in any course yet')" :text="__('Browse the catalog and start your first course.')">
                <a class="btn btn-primary" href="{{ route('learning.index', 'tech') }}">{{ __('Browse courses') }}</a>
            </x-empty>
        @else
            <div class="grid-cards">
                @foreach ($continueLearning as $row)
                    <a href="{{ route('learning.show', $row->content) }}" class="card card-hover card-pad">
                        <div class="flex between items-center mb-2"><span class="badge">{{ $row->percent }}%</span><span class="muted sm">{{ $row->done }}/{{ $row->total }} {{ __('lessons') }}</span></div>
                        <div class="bold" style="font-size:1.1rem">{{ $row->content->display_title }}</div>
                        <div class="progress mt-3"><span style="width:{{ $row->percent }}%"></span></div>
                        <span class="btn btn-primary btn-sm mt-4">{{ $row->percent >= 100 ? __('Review course') : __('Continue') }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    @if ($isTeacher)
        <section class="section" style="padding-top:2rem"><div class="card card-pad flex between items-center wrap gap-3"><div><b>🧑‍🏫 {{ __('Teacher area') }}</b><div class="muted">{{ __('Students, progress and invitations.') }}</div></div><a href="{{ route('teacher.index') }}" class="btn btn-ghost">{{ __('Open') }}</a></div></section>
    @endif

    @foreach ([['tech', $techContents, __('Tech courses'), 'tech'], ['business', $businessContents, __('Business courses'), 'business']] as [$track, $items, $title, $t])
        @if ($items->isNotEmpty())
            <section class="section" style="padding-top:2.5rem">
                <div class="section-head"><h2>{{ $title }}</h2><a href="{{ route('learning.index', $t) }}" class="btn btn-ghost btn-sm">{{ __('See all courses') }} →</a></div>
                <div class="grid-cards">@foreach ($items->take(3) as $c)<x-course-card :content="$c" />@endforeach</div>
            </section>
        @endif
    @endforeach
</div>
@endsection
