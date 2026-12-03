@extends('layouts.app')
@section('title', __('AI Mentor'))
@section('content')
@php
    $lessonId = request('lesson');
    $initial = $active ? $active->messages->map(fn ($m) => ['role' => $m->role, 'content' => $m->content])->values() : collect();
@endphp
<x-page-head :title="'✨ ' . __('AI Mentor')" :subtitle="__('Ask about a lesson, get explanations, or find the right course.')" />
<div class="container-x section" style="padding-top:2rem">
    <div class="course-layout" style="margin-top:0;grid-template-columns:260px 1fr">
        <aside class="card card-pad">
            <a href="{{ route('assistant.index') }}" class="btn btn-primary btn-block mb-4">＋ {{ __('New chat') }}</a>
            <div class="stack">
                @forelse ($conversations as $c)
                    <div class="flex gap-2 items-center">
                        <a href="{{ route('assistant.index', ['c' => $c->id]) }}" class="lesson-row" style="flex:1;padding:.5rem .7rem;{{ $active && $active->id === $c->id ? 'border-color:var(--brand-500);background:var(--brand-50)' : '' }}"><span class="sm" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $c->title ?: __('New chat') }}</span></a>
                    </div>
                @empty
                    <p class="muted sm">{{ __('No conversations yet.') }}</p>
                @endforelse
            </div>
        </aside>
        <div class="card card-pad" x-data="mentor({ sendUrl: '{{ route('assistant.send') }}', conversationId: {{ $active?->id ?? 'null' }}, lessonId: {{ $lessonId ? (int) $lessonId : 'null' }}, messages: {{ \Illuminate\Support\Js::from($initial) }}, errorText: {{ \Illuminate\Support\Js::from(__('Something went wrong. Please try again.')) }} })">
            <div class="chat-box" x-ref="box">
                <div class="bubble bot" x-show="messages.length === 0">{{ __('Hi! I am your learning mentor. Ask me anything about your courses, or tell me what you want to learn and I will suggest a path.') }}</div>
                <template x-for="(m, i) in messages" :key="i"><div class="bubble" :class="m.role === 'user' ? 'user' : 'bot'" x-text="m.content"></div></template>
                <div class="bubble bot" x-show="busy" x-cloak>…</div>
            </div>
            <p class="err mt-2" x-show="error" x-text="error" x-cloak></p>
            <form class="flex gap-2 mt-4" @submit.prevent="send()">
                <input class="input" x-model="input" maxlength="{{ config('assistant.max_input_chars') }}" placeholder="{{ __('Type your question…') }}" :disabled="busy" required>
                <button class="btn btn-primary" :disabled="busy">{{ __('Send') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
