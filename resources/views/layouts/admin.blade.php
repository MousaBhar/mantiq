<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', __('Admin')) · {{ __('Mantiq') }}</title>
    <link rel="icon" href="{{ asset('icons/icon-192.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    $nav = [
        [__('Dashboard'), 'admin.dashboard', '📊', 'admin'],
        [__('Content'), 'admin.contents.index', '🎬', 'admin/contents*'],
        [__('Categories'), 'admin.categories.index', '🗂', 'admin/categories*'],
        [__('Orders'), 'admin.orders.index', '🧾', 'admin/orders*'],
        [__('Users'), 'admin.users.index', '👥', 'admin/users*'],
    ];
    $pending = \App\Models\Order::where('status', 'pending')->count();
@endphp
<div class="admin-shell">
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="logo"><span class="logo-mark">{{ is_rtl() ? 'م' : 'M' }}</span> {{ __('Mantiq') }}</a>
        @foreach ($nav as [$label, $route, $ico, $pattern])
            <a href="{{ route($route) }}" class="side-link {{ request()->is($pattern) ? 'active' : '' }}">{{ $ico }} <span style="flex:1">{{ $label }}</span>@if ($route === 'admin.orders.index' && $pending)<span class="dot" style="position:static">{{ $pending }}</span>@endif</a>
        @endforeach
        <div class="side-title">{{ __('Shortcuts') }}</div>
        <a href="{{ route('teacher.index') }}" class="side-link">🧑‍🏫 {{ __('Teacher area') }}</a>
        <a href="{{ route('home') }}" class="side-link">🌐 {{ __('View site') }}</a>
        <a href="{{ route('locale.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="side-link">🌍 {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:1rem">@csrf<button class="side-link" style="width:100%;background:none;border:0;cursor:pointer;font:inherit;color:inherit">⎋ {{ __('Sign out') }}</button></form>
    </aside>
    <main class="admin-main">
        <div class="admin-top">
            <h1>@yield('heading', View::yieldContent('title'))</h1>
            <div class="flex gap-2">@yield('actions')</div>
        </div>
        @if (session('success'))<div class="alert alert-ok">✓ <span>{{ __(session('success')) }}</span></div>@endif
        @if (session('error'))<div class="alert alert-bad">⚠ <span>{{ __(session('error')) }}</span></div>@endif
        @if ($errors->any())<div class="alert alert-bad" role="alert">⚠ <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
