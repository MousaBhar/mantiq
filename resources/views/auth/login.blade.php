@extends('layouts.auth')
@section('title', __('Log in'))
@section('content')
    <h1 style="font-size:2rem;font-weight:800">{{ __('Welcome back') }} 👋</h1>
    <p class="muted mb-6">{{ __('Log in to continue learning where you stopped.') }}</p>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <x-field name="email" type="email" :label="__('Email')" required autocomplete="email" placeholder="name@example.com" />
        <x-field name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
        <div class="flex between items-center mb-4">
            <label class="check sm"><input type="checkbox" name="remember" value="1"> {{ __('Remember me') }}</label>
            <a href="{{ route('password.request') }}" class="sm bold" style="color:var(--brand-600)">{{ __('Forgot password?') }}</a>
        </div>
        <button class="btn btn-primary btn-lg btn-block" type="submit">{{ __('Log in') }}</button>
    </form>

    @if (config('services.google.client_id'))
        <div class="divider">{{ __('or') }}</div>
        <a href="{{ route('auth.google') }}" class="btn btn-ghost btn-block">{{ __('Continue with Google') }}</a>
    @endif

    <p class="center mt-6 muted">{{ __("Don't have an account?") }} <a href="{{ route('register') }}" class="bold" style="color:var(--brand-600)">{{ __('Sign up') }}</a></p>
@endsection
