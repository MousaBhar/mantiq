@php
    $user = auth()->user();
    $unread = $user ? $user->unreadNotifications()->count() : 0;
    $other = app()->getLocale() === 'ar' ? 'en' : 'ar';
    $links = [
        ['route' => 'home', 'label' => __('Home'), 'match' => 'home'],
        ['route' => ['learning.index', 'tech'], 'label' => __('Tech'), 'match' => 'learning.index'],
        ['route' => ['learning.index', 'business'], 'label' => __('Business'), 'match' => 'learning.index'],
        ['route' => 'learning.podcasts', 'label' => __('Podcasts'), 'match' => 'learning.podcasts'],
    ];
@endphp
<header class="nav" x-data="{ open: false }">
    <div class="container-x nav-inner">
        <a href="{{ route('home') }}" class="logo"><span class="logo-mark">{{ is_rtl() ? 'م' : 'M' }}</span> {{ __('Mantiq') }}</a>

        <nav class="nav-links" aria-label="Main">
            @foreach ($links as $l)
                @php
                    $url = is_array($l['route']) ? route($l['route'][0], $l['route'][1]) : route($l['route']);
                    $active = is_array($l['route'])
                        ? request()->is('learn/' . $l['route'][1])
                        : request()->routeIs($l['match']);
                @endphp
                <a href="{{ $url }}" class="nav-link {{ $active ? 'active' : '' }}">{{ $l['label'] }}</a>
            @endforeach
        </nav>

        <span class="nav-spacer"></span>

        <form action="{{ route('search') }}" class="search-form" role="search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search for a course or lesson…') }}" maxlength="80" aria-label="{{ __('Search') }}">
        </form>

        <a href="{{ route('locale.switch', $other) }}" class="icon-btn" title="{{ $other === 'ar' ? 'العربية' : 'English' }}" style="font-weight:800;font-size:.85rem" hreflang="{{ $other }}">{{ $other === 'ar' ? 'ع' : 'EN' }}</a>

        @auth
            <a href="{{ route('notifications.index') }}" class="icon-btn" aria-label="{{ __('Notifications') }}">
                🔔 @if ($unread) <span class="dot">{{ $unread > 9 ? '9+' : $unread }}</span> @endif
            </a>
            <div style="position:relative" x-data="{ o: false }" @click.outside="o = false">
                <button type="button" class="avatar" style="border:0;cursor:pointer;padding:0" @click="o = !o" aria-label="{{ __('Account') }}">
                    @if ($user->avatarUrl()) <img class="avatar" src="{{ $user->avatarUrl() }}" alt=""> @else {{ $user->initials() }} @endif
                </button>
                <div class="menu" x-show="o" x-cloak x-transition>
                    <div style="padding:.6rem .75rem"><div class="bold">{{ $user->name }}</div><div class="muted sm">{{ $user->email }}</div></div>
                    <hr>
                    <a href="{{ route('dashboard') }}">📚 {{ __('My learning') }}</a>
                    <a href="{{ route('certificates.index') }}">🎓 {{ __('My Certificates') }}</a>
                    <a href="{{ route('review.index') }}">🔁 {{ __('Daily review') }}</a>
                    <a href="{{ route('assistant.index') }}">✨ {{ __('AI Mentor') }}</a>
                    <a href="{{ route('orders.index') }}">🧾 {{ __('My orders') }}</a>
                    <a href="{{ route('profile.edit') }}">⚙ {{ __('Profile') }}</a>
                    @if ($user->isTeacher() || $user->isAdmin())<a href="{{ route('teacher.index') }}">🧑‍🏫 {{ __('Teacher area') }}</a>@endif
                    @if ($user->isAdmin())<a href="{{ route('admin.dashboard') }}">🛠 {{ __('Admin panel') }}</a>@endif
                    <hr>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">⎋ {{ __('Sign out') }}</button></form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm" style="display:inline-flex">{{ __('Log in') }}</a>
            <a href="{{ route('register') }}" class="btn btn-primary btn-sm nav-register">{{ __('Sign up') }}</a>
        @endauth

        <button type="button" class="icon-btn burger" @click="open = !open" aria-label="Menu">☰</button>
    </div>

    <div class="mobile-nav" x-show="open" x-cloak x-transition>
        <form action="{{ route('search') }}" class="mb-2"><input class="input" type="search" name="q" placeholder="{{ __('Search for a course or lesson…') }}"></form>
        @foreach ($links as $l)
            <a href="{{ is_array($l['route']) ? route($l['route'][0], $l['route'][1]) : route($l['route']) }}">{{ $l['label'] }}</a>
        @endforeach
    </div>
</header>
