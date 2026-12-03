@extends('layouts.app')
@section('title', $track === 'tech' ? __('Tech courses') : __('Business courses'))
@section('content')
<x-page-head :title="$track === 'tech' ? __('Tech courses') : __('Business courses')" :subtitle="$track === 'tech' ? __('Programming, data, design and more.') : __('Management, marketing, leadership and more.')" />
<div class="container-x section" style="padding-top:2rem" x-data="{ q: '', cat: 'all' }">
    @php $cats = $contents->pluck('category')->filter()->unique('id')->values(); @endphp
    <div class="flex between items-center wrap gap-3 mb-6">
        <div class="flex wrap gap-2">
            <button type="button" class="chip" :style="cat==='all' ? 'background:var(--brand-600);color:#fff;border-color:var(--brand-600)' : ''" @click="cat='all'">{{ __('All') }}</button>
            @foreach ($cats as $c)
                <button type="button" class="chip" :style="cat==={{ $c->id }} ? 'background:var(--brand-600);color:#fff;border-color:var(--brand-600)' : ''" @click="cat={{ $c->id }}">{{ $c->display_name }}</button>
            @endforeach
        </div>
        <input class="input" style="max-width:260px" type="search" x-model="q" placeholder="{{ __('Filter courses…') }}">
    </div>

    @if ($contents->isEmpty())
        <x-empty icon="📚" :title="__('No courses yet')" :text="__('New courses are added regularly. Check back soon.')" />
    @else
        <div class="grid-cards">
            @foreach ($contents as $c)
                <div x-show="(cat==='all' || cat==={{ $c->category_id ?? 0 }}) && ({{ \Illuminate\Support\Js::from(mb_strtolower($c->title . ' ' . $c->title_ar)) }}).includes(q.toLowerCase())" x-transition.opacity>
                    <x-course-card :content="$c" />
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
