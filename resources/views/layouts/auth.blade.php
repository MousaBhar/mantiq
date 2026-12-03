<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · {{ __('Mantiq') }}</title>
    <meta name="theme-color" content="#4f46e5">
    <link rel="icon" href="{{ asset('icons/icon-192.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="auth-wrap">
    <aside class="auth-side">
        <a href="{{ route('home') }}" class="logo" style="color:#fff"><span class="logo-mark">{{ is_rtl() ? 'م' : 'M' }}</span> {{ __('Mantiq') }}</a>
        <div>
            <h2 style="font-size:2.3rem;font-weight:800;line-height:1.3">{{ __('Think clearly. Learn deeply. Build your future.') }}</h2>
            <p style="color:#c7d2fe;margin-top:1rem;font-size:1.1rem;max-width:28rem">{{ __('Structured courses, short quizzes, spaced review and certificates you can verify with a QR code.') }}</p>
            <div class="stat-row">
                <div class="stat"><b>🎓</b><span>{{ __('Verified certificates') }}</span></div>
                <div class="stat"><b>🎬</b><span>{{ __('Video lessons') }}</span></div>
                <div class="stat"><b>🌍</b><span>{{ __('Arabic & English') }}</span></div>
            </div>
        </div>
        <span style="color:#a5b4fc;font-size:.9rem">© {{ date('Y') }} {{ __('Mantiq') }}</span>
    </aside>
    <main class="auth-main">
        <div class="auth-box">
            <div class="flex between items-center mb-6">
                <a href="{{ route('home') }}" class="muted sm">← {{ __('Back to home') }}</a>
                <a href="{{ route('locale.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="chip">{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>
            </div>
            @if (session('success'))<div class="alert alert-ok">✓ <span>{{ __(session('success')) }}</span></div>@endif
            @if ($errors->any())
                <div class="alert alert-bad" role="alert">⚠ <span>{{ $errors->first() }}</span></div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
