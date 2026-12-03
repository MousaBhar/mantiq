@extends('layouts.app')
@section('title', __('Course invitation'))
@section('content')
<div class="container-x container-narrow section" style="padding-top:3rem">
    <div class="card card-pad center">
    @if ($state === 'invalid')
        <div style="font-size:3rem">⛔</div><h1 class="bold" style="font-size:1.5rem">{{ __('This invitation is invalid or has expired.') }}</h1>
        <a href="{{ route('home') }}" class="btn btn-primary mt-4">{{ __('Back to home') }}</a>
    @elseif ($state === 'mismatch')
        <div style="font-size:3rem">✉️</div><h1 class="bold" style="font-size:1.5rem">{{ __('This invitation was sent to a different email address.') }}</h1>
        <p class="muted mt-2">{{ __('Log in with the invited email to accept it.') }}</p>
    @else
        <div style="font-size:3rem">🎁</div>
        <h1 class="bold" style="font-size:1.6rem">{{ __("You're invited to join") }}</h1>
        <p style="font-size:1.2rem;font-weight:700;color:var(--brand-700);margin:.5rem 0">{{ $invitation->content->display_title }}</p>
        <p class="muted">{{ __('Log in or create an account with') }} <b dir="ltr">{{ $invitation->email }}</b> {{ __('to accept.') }}</p>
        <div class="flex gap-3 mt-6" style="justify-content:center"><a href="{{ route('login') }}" class="btn btn-primary">{{ __('Log in') }}</a><a href="{{ route('register') }}" class="btn btn-ghost">{{ __('Sign up') }}</a></div>
    @endif
    </div>
</div>
@endsection
