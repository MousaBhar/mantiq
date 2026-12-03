@extends('layouts.app')
@section('title', __('Daily review'))
@section('content')
<x-page-head :title="__('Daily review')" :subtitle="__('Revisit lessons at the right time so they stay in your memory.')" />
<div class="container-x container-narrow section" style="padding-top:2rem">
    @if ($reviews->isEmpty())
        <x-empty icon="🌿" :title="__('Nothing to review right now')" :text="__('Complete lessons and they will appear here when it is time to review them.')">
            <a class="btn btn-primary" href="{{ route('dashboard') }}">{{ __('My learning') }}</a>
        </x-empty>
    @else
        <div class="stack">
            @foreach ($reviews as $r)
                <div class="card card-pad">
                    <div class="muted sm">{{ $r->lesson->content?->display_title }}</div>
                    <div class="bold" style="font-size:1.15rem">{{ $r->lesson->display_title }}</div>
                    <p class="muted sm mt-2">{{ __('Try to recall the key ideas of this lesson, then tell us how it went.') }}</p>
                    <div class="flex gap-2 wrap mt-4">
                        <a class="btn btn-ghost btn-sm" href="{{ route('learning.lessons.show', $r->lesson) }}">{{ __('Open lesson') }}</a>
                        <form method="POST" action="{{ route('review.answer', $r->id) }}">@csrf<input type="hidden" name="remembered" value="1"><button class="btn btn-ok btn-sm">✓ {{ __('I remembered it') }}</button></form>
                        <form method="POST" action="{{ route('review.answer', $r->id) }}">@csrf<input type="hidden" name="remembered" value="0"><button class="btn btn-danger btn-sm">✗ {{ __('I forgot') }}</button></form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    @if ($upcoming->isNotEmpty())
        <h2 class="bold mt-8 mb-4">{{ __('Coming up') }}</h2>
        <div class="stack">@foreach ($upcoming as $u)<div class="lesson-row"><span class="lesson-num">⏰</span><div style="flex:1"><div class="bold sm">{{ $u->lesson->display_title }}</div><div class="muted sm">{{ $u->lesson->content?->display_title }}</div></div><span class="badge badge-gray">{{ $u->due_at->diffForHumans() }}</span></div>@endforeach</div>
    @endif
</div>
@endsection
