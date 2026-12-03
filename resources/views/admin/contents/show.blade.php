@extends('layouts.admin')
@section('title', $content->title_ar ?: $content->title)
@section('actions')
    <a class="btn btn-ghost" href="{{ route('admin.contents.edit', $content) }}">{{ __('Edit') }}</a>
    @if ($content->type === 'course')<a class="btn btn-primary" href="{{ route('admin.contents.lessons.create', $content) }}">＋ {{ __('Add lesson') }}</a>@endif
@endsection
@section('content')
<div class="card card-pad stack mb-4">
    <div class="flex gap-2 wrap"><span class="badge">{{ __(ucfirst($content->type)) }}</span><span class="badge badge-gray">{{ $content->track ? __(ucfirst($content->track)) : __('Standalone') }}</span><span class="badge {{ $content->status === 'published' ? 'badge-ok' : 'badge-warn' }}">{{ __(ucfirst($content->status)) }}</span><span class="badge badge-gray">{{ money($content->price) }}</span></div>
    <p class="muted">{{ $content->description }}</p>
    @if ($content->status === 'published' && $content->type === 'course')<a class="btn btn-ghost btn-sm" style="align-self:start" href="{{ route('learning.show', $content) }}" target="_blank">🌐 {{ __('View on site') }}</a>@endif
</div>
@if ($content->type === 'course')
<div class="card card-pad"><h3 class="bold mb-4">{{ __('Lessons') }} ({{ $content->lessons->count() }})</h3>
    <div class="stack">@forelse ($content->lessons as $l)
        <div class="lesson-row"><span class="lesson-num">{{ $l->sort_order }}</span><div style="flex:1"><div class="bold">{{ $l->title }}</div><div class="muted sm">{{ $l->video_url ? '🎬' : '' }} {{ $l->questions()->count() ? '🧠 ' . $l->questions()->count() : '' }} {{ $l->is_preview ? '· ' . __('Free preview') : '' }}</div></div>
        <a class="btn btn-ghost btn-sm" href="{{ route('admin.contents.lessons.show', [$content, $l]) }}">{{ __('Open') }}</a></div>
    @empty<p class="muted">{{ __('No lessons yet.') }}</p>@endforelse</div></div>
@endif
@endsection
