@extends('layouts.app')
@section('title', __('Quiz') . ' · ' . $lesson->display_title)
@section('content')
<div class="container-x container-narrow section" style="padding-top:2rem">
    <a class="muted sm" href="{{ route('learning.lessons.show', $lesson) }}">← {{ $lesson->display_title }}</a>
    <h1 style="font-size:1.8rem;font-weight:800;margin:.4rem 0 1rem">🧠 {{ __('Quiz') }}</h1>
    @if ($lastAttempt)
        <div class="alert alert-info">{{ __('Your last score') }}: <b>{{ rtrim(rtrim(number_format($lastAttempt->score, 1), '0'), '.') }}/20</b> — <a href="{{ route('quiz.attempt', $lastAttempt) }}" style="text-decoration:underline">{{ __('View details') }}</a></div>
    @endif
    <form method="POST" action="{{ route('quiz.submit', $lesson) }}" class="stack">
        @csrf
        @foreach ($questions as $i => $q)
            <fieldset class="card card-pad">
                <legend class="bold" style="font-size:1.05rem;padding:0">{{ $i + 1 }}. {{ $q->display_question }}</legend>
                <div class="stack mt-3">
                    @foreach ($q->display_options as $oi => $opt)
                        <label class="opt"><input type="radio" name="answers[{{ $q->id }}]" value="{{ $oi }}" required> <span>{{ $opt }}</span></label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
        <button class="btn btn-primary btn-lg" type="submit">{{ __('Submit answers') }}</button>
    </form>
</div>
@endsection
