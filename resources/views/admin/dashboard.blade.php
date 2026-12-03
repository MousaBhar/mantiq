@extends('layouts.admin')
@section('title', __('Dashboard'))
@section('content')
@php
    $cards = [
        ['👥', $totalUsers, __('Users')], ['🎬', $totalContent, __('Content items')], ['✅', $publishedContent, __('Published')],
        ['📝', $draftContent, __('Drafts')], ['🗂', $totalCategories, __('Categories')], ['💻', $techContent, __('Tech')],
        ['💼', $businessContent, __('Business')], ['🎙', $podcastContent, __('Podcasts')],
    ];
    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
    $revenue = \App\Models\Order::where('status', 'paid')->sum('amount');
    $certs = \App\Models\Certificate::count();
@endphp
<div class="grid-cards" style="grid-template-columns:repeat(auto-fill,minmax(210px,1fr))">
    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="card kpi card-hover" style="border-color:{{ $pendingOrders ? 'var(--accent)' : 'var(--line)' }}"><div class="ico">🧾</div><b>{{ $pendingOrders }}</b><span>{{ __('Orders awaiting review') }}</span></a>
    <div class="card kpi"><div class="ico">💰</div><b>{{ money($revenue) }}</b><span>{{ __('Confirmed revenue') }}</span></div>
    <div class="card kpi"><div class="ico">🎓</div><b>{{ $certs }}</b><span>{{ __('Certificates issued') }}</span></div>
    @foreach ($cards as [$ico, $n, $label])<div class="card kpi"><div class="ico">{{ $ico }}</div><b>{{ $n }}</b><span>{{ $label }}</span></div>@endforeach
</div>
<div class="card card-pad mt-6"><h2 class="bold mb-4" style="font-size:1.2rem">{{ __('Recent activity') }}</h2>
    <div class="stack">@forelse ($recentActivity as $a)
        <div class="lesson-row"><span class="lesson-num">{{ $a['icon'] }}</span><div style="flex:1"><div class="bold sm">{{ __($a['title']) }}</div><div class="muted sm">{{ $a['description'] }}</div></div><span class="muted sm">{{ $a['date']?->diffForHumans() }}</span></div>
    @empty<p class="muted">{{ __('Nothing yet.') }}</p>@endforelse</div></div>
@endsection
