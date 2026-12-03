@extends('layouts.app')
@section('title', __('Search'))
@section('content')
<x-page-head :title="__('Search')">
    <form action="{{ route('search') }}" class="mt-4" style="max-width:560px"><input class="input" type="search" name="q" value="{{ $q }}" placeholder="{{ __('Search for a course or lesson…') }}" autofocus maxlength="80"></form>
</x-page-head>
<div class="container-x section" style="padding-top:2rem">
    @if ($results === null)
        <x-empty icon="🔎" :title="__('Type something to search')" />
    @elseif ($results['contents']->isEmpty() && $results['lessons']->isEmpty())
        <x-empty icon="🤷" :title="__('No results found')" :text="__('Try different keywords.')" />
    @else
        @if ($results['contents']->isNotEmpty())
            <h2 class="bold mb-4" style="font-size:1.3rem">{{ __('Courses') }}</h2>
            <div class="grid-cards">@foreach ($results['contents'] as $c)<x-course-card :content="$c" />@endforeach</div>
        @endif
        @if ($results['lessons']->isNotEmpty())
            <h2 class="bold mb-4 mt-8" style="font-size:1.3rem">{{ __('Lessons') }}</h2>
            <div class="stack">@foreach ($results['lessons'] as $l)
                <a class="lesson-row" href="{{ route('learning.show', $l->content_id) }}"><span class="lesson-num">▶</span><div><div class="bold">{{ $l->display_title }}</div><div class="muted sm">{{ $l->content?->display_title }}</div></div></a>
            @endforeach</div>
        @endif
    @endif
</div>
@endsection
