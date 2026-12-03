@extends('layouts.auth')
@section('title', __('Forgot password?'))
@section('content')
    <h1 style="font-size:2rem;font-weight:800">{{ __('Forgot password?') }}</h1>
    <p class="muted mb-6">{{ __('Enter your email and we will send you a link to reset your password.') }}</p>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <x-field name="email" type="email" :label="__('Email')" required autocomplete="email" />
        <button class="btn btn-primary btn-lg btn-block" type="submit">{{ __('Send reset link') }}</button>
    </form>
    <p class="center mt-6"><a href="{{ route('login') }}" class="bold" style="color:var(--brand-600)">← {{ __('Back to log in') }}</a></p>
@endsection
