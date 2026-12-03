@extends('layouts.app')
@section('title', __('Notifications'))
@section('content')
<x-page-head :title="__('Notifications')" />
<div class="container-x container-narrow section" style="padding-top:2rem">
    <div class="flex between items-center mb-4"><span class="muted">{{ $notifications->total() }}</span>
        <form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="btn btn-ghost btn-sm">{{ __('Mark all as read') }}</button></form></div>
    @forelse ($notifications as $n)
        <a href="{{ route('notifications.open', $n->id) }}" class="lesson-row mb-2" style="{{ $n->read_at ? '' : 'border-color:var(--brand-200);background:var(--brand-50)' }}">
            <span class="lesson-num">{{ $n->read_at ? '✓' : '🔔' }}</span>
            <div style="flex:1"><div class="bold">{{ __($n->data['title'] ?? '') }}</div><div class="muted sm">{{ $n->data['message'] ?? '' }}</div></div>
            <span class="muted sm">{{ $n->created_at->diffForHumans() }}</span>
        </a>
    @empty
        <x-empty icon="🔔" :title="__('No notifications')" />
    @endforelse
    <div class="pagination">{{ $notifications->links() }}</div>
</div>
@endsection
