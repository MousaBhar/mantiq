@extends('layouts.auth')
@section('title', __('Sign up'))
@section('content')
    <h1 style="font-size:2rem;font-weight:800">{{ __('Create your account') }} 🚀</h1>
    <p class="muted mb-6">{{ __('Free to join. Start learning in less than a minute.') }}</p>

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <x-field name="name" :label="__('Full name')" required autocomplete="name" />
        <x-field name="email" type="email" :label="__('Email')" required autocomplete="email" />
        <x-field name="password" type="password" :label="__('Password')" required autocomplete="new-password" :hint="__('At least 8 characters.')" />
        <x-field name="password_confirmation" type="password" :label="__('Confirm password')" required autocomplete="new-password" />
        <p class="hint mb-4">{{ __('By signing up you agree to our') }} <a href="{{ route('pages.terms') }}" style="text-decoration:underline">{{ __('Terms of use') }}</a> {{ __('and') }} <a href="{{ route('pages.privacy') }}" style="text-decoration:underline">{{ __('Privacy policy') }}</a>.</p>
        <button class="btn btn-primary btn-lg btn-block" type="submit">{{ __('Create account') }}</button>
    </form>

    @if (config('services.google.client_id'))
        <div class="divider">{{ __('or') }}</div>
        <a href="{{ route('auth.google') }}" class="btn btn-ghost btn-block">{{ __('Continue with Google') }}</a>
    @endif

    <p class="center mt-6 muted">{{ __('Already have an account?') }} <a href="{{ route('login') }}" class="bold" style="color:var(--brand-600)">{{ __('Log in') }}</a></p>
@endsection
