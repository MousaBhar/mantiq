@extends('layouts.app')
@section('title', __('Podcasts'))
@section('content')
<x-page-head :title="__('Podcasts')" :subtitle="__('Listen and learn on the go.')" />
<div class="container-x section" style="padding-top:2rem">
    @if ($podcasts->isEmpty())
        <x-empty icon="🎙" :title="__('No podcasts yet')" />
    @else
        <div class="grid-2">
            @foreach ($podcasts as $p)
                @php $embed = \App\Support\VideoEmbed::toEmbedUrl($p->media_url); @endphp
                <div class="card" style="overflow:hidden">
                    @if ($embed)<div class="player" style="border-radius:0;box-shadow:none"><iframe src="{{ $embed }}" title="{{ $p->display_title }}" loading="lazy" allow="accelerometer; encrypted-media; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
                    @elseif ($p->media_url)<div class="card-pad"><audio controls preload="none" style="width:100%" src="{{ $p->media_url }}"></audio></div>@endif
                    <div class="card-pad">
                        <h3 class="bold" style="font-size:1.15rem">{{ $p->display_title }}</h3>
                        <p class="muted mt-2">{{ $p->display_description }}</p>
                        @if ($p->duration_minutes)<span class="badge mt-3">⏱ {{ $p->duration_minutes }} {{ __('min') }}</span>@endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
