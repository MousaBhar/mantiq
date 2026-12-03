@extends('layouts.admin')
@section('title', $lesson->title)
@section('actions')<a class="btn btn-ghost" href="{{ route('admin.contents.lessons.edit', [$content, $lesson]) }}">{{ __('Edit') }}</a><a class="btn btn-ghost" href="{{ route('admin.contents.lessons.index', $content) }}">← {{ __('Back') }}</a>@endsection
@section('content')
@if ($lesson->embed_url)<div class="player mb-4" style="max-width:760px"><iframe src="{{ $lesson->embed_url }}" allowfullscreen loading="lazy"></iframe></div>@endif
<div class="grid-2" style="grid-template-columns:1.3fr 1fr;align-items:start">
    <div class="card card-pad">
        <h3 class="bold mb-4">🧠 {{ __('Quiz questions') }} ({{ $lesson->questions->count() }})</h3>
        <div class="stack">
            @forelse ($lesson->questions as $q)
                <div class="card card-pad" style="box-shadow:none"><div class="flex between gap-3"><b>{{ $q->question_ar ?: $q->question }}</b>
                    <form method="POST" action="{{ route('admin.lessons.questions.destroy', [$content, $lesson, $q]) }}" data-confirm="{{ __('Are you sure?') }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">✕</button></form></div>
                    <ol class="sm mt-2" style="padding-inline-start:1.2rem;list-style:decimal">@foreach ($q->options as $i => $o)<li style="{{ $i === $q->correct_index ? 'color:var(--ok);font-weight:700' : '' }}">{{ $o }}</li>@endforeach</ol></div>
            @empty<p class="muted">{{ __('No questions yet. Add the first one →') }}</p>@endforelse
        </div>
    </div>
    <form method="POST" action="{{ route('admin.lessons.questions.store', [$content, $lesson]) }}" class="card card-pad">@csrf
        <h3 class="bold mb-4">＋ {{ __('Add question') }}</h3>
        <x-field name="question" type="textarea" :label="__('Question')" rows="2" required />
        @for ($i = 0; $i < 4; $i++)
            <div class="field"><label class="label">{{ __('Option') }} {{ $i + 1 }}</label><div class="flex gap-2 items-center"><input type="radio" name="correct_index" value="{{ $i }}" @checked($i === 0) title="{{ __('Correct answer') }}" style="accent-color:var(--ok)"><input class="input" name="options[]" @required($i < 2)></div></div>
        @endfor
        <p class="hint mb-4">{{ __('Select the radio button next to the correct option.') }}</p>
        <details class="mb-4"><summary class="bold" style="cursor:pointer">🌐 {{ __('Arabic version (optional)') }}</summary>
            <div class="mt-3">
                <x-field name="question_ar" type="textarea" :label="__('Question (Arabic)')" rows="2" dir="rtl" />
                @for ($i = 0; $i < 4; $i++)<div class="field"><input class="input" name="options_ar[]" dir="rtl" placeholder="{{ __('Option') }} {{ $i + 1 }} (AR)"></div>@endfor
                <x-field name="explanation_ar" type="textarea" :label="__('Explanation (Arabic)')" rows="2" dir="rtl" />
            </div>
        </details>
        <x-field name="explanation" type="textarea" :label="__('Explanation (optional)')" rows="2" />
        <button class="btn btn-primary btn-block">{{ __('Add question') }}</button>
    </form>
</div>
@endsection
