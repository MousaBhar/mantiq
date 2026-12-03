@extends('layouts.app')
@section('title', __('Quiz result'))
@section('content')
@php $ok = $attempt->passed(); $pct = (int) round($attempt->score / 20 * 100); @endphp
<div class="container-x container-narrow section" style="padding-top:2rem">
    <div class="card card-pad center">
        <div class="score-ring" style="--p:{{ $pct }}"><div>{{ rtrim(rtrim(number_format($attempt->score, 1), '0'), '.') }}<small class="muted" style="font-size:1rem">/20</small></div></div>
        <h1 style="font-size:1.7rem;font-weight:800;margin-top:1rem">{{ $ok ? __('Great job! You passed.') : __('Keep going — review and try again.') }} {{ $ok ? '🎉' : '💪' }}</h1>
        <p class="muted mt-2">{{ $attempt->correct }} / {{ $attempt->total }} {{ __('correct answers') }} · {{ __('Pass mark') }}: {{ $passMark }}/20</p>
        <div class="flex gap-3 wrap mt-6" style="justify-content:center">
            <a class="btn btn-primary" href="{{ route('quiz.show', $attempt->lesson) }}">{{ __('Try again') }}</a>
            <a class="btn btn-ghost" href="{{ route('learning.lessons.show', $attempt->lesson) }}">{{ __('Back to lesson') }}</a>
        </div>
    </div>
    <h2 class="bold mt-8 mb-4" style="font-size:1.3rem">{{ __('Review your answers') }}</h2>
    <div class="stack">
        @foreach ($questions as $i => $q)
            @php $d = $attempt->answers[$q->id] ?? ['picked' => null, 'correct' => false]; @endphp
            <div class="card card-pad">
                <div class="bold mb-2">{{ $i + 1 }}. {{ $q->display_question }}</div>
                <div class="stack">
                    @foreach ($q->display_options as $oi => $opt)
                        <div class="opt {{ $oi === $q->correct_index ? 'right' : ($oi === ($d['picked'] ?? null) ? 'wrong' : '') }}">
                            <span>{{ $oi === $q->correct_index ? '✓' : ($oi === ($d['picked'] ?? null) ? '✗' : '○') }}</span> {{ $opt }}
                        </div>
                    @endforeach
                </div>
                @if ($q->display_explanation)<p class="muted sm mt-3">💡 {{ $q->display_explanation }}</p>@endif
            </div>
        @endforeach
    </div>
</div>
@endsection
