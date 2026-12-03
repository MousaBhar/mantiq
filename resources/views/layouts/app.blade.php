<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Mantiq')) · {{ __('Mantiq') }}</title>
    <meta name="description" content="@yield('description', __('Mantiq is a bilingual learning platform with free and paid courses, quizzes and verifiable certificates.'))">
    <meta name="theme-color" content="#4f46e5">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icons/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <meta property="og:title" content="@yield('title', __('Mantiq'))">
    <meta property="og:type" content="website">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    @include('partials.nav')

    <main>
        @include('partials.flash')
        @yield('content')
    </main>

    @unless (View::hasSection('no-footer'))
        @include('partials.footer')
    @endunless
    @stack('scripts')
</body>
</html>
