@extends('layouts.app')

@section('title', 'Mantiq - Your Learning Space')

@section('content')
@php
    $firstName = explode(' ', trim($user->name))[0] ?? $user->name;
    $userInitial = strtoupper(mb_substr($user->name, 0, 1));
@endphp

<div class="learner-dashboard">
    <header class="learner-topbar">
        <a class="learner-brand" href="{{ route('dashboard') }}" aria-label="Mantiq home">
            <span class="learner-brand-mark">M</span>
            <span>Mantiq</span>
        </a>

        <div class="learner-topbar-actions">
            <a class="learner-mentor-link" href="{{ route('assistant.index') }}">
                <span aria-hidden="true">✦</span>
                <span>Learning mentor</span>
            </a>

            <div class="learner-user-chip">
                <span class="learner-avatar" aria-hidden="true">{{ $userInitial }}</span>
                <span class="learner-user-name">{{ $user->name }}</span>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="learner-logout-form">
                @csrf
                <button type="submit" class="learner-logout" aria-label="Log out">Log out</button>
            </form>
        </div>
    </header>

    <main class="learner-main">
        <section class="learner-hero">
            <div class="learner-hero-copy">
                <span class="learner-eyebrow">YOUR LEARNING SPACE</span>
                <h1>Welcome back, {{ $firstName }}<span aria-hidden="true">.</span></h1>
                <p>Keep building your skills, explore new ideas, and take the next step in your learning journey.</p>
                <a class="learner-primary-button" href="#learning-paths">
                    Explore learning paths <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="learner-hero-art" aria-hidden="true">
                <div class="learner-art-ring learner-art-ring-one"></div>
                <div class="learner-art-ring learner-art-ring-two"></div>
                <div class="learner-art-core">M</div>
                <span class="learner-art-star learner-art-star-one">✦</span>
                <span class="learner-art-star learner-art-star-two">✧</span>
                <span class="learner-art-label">LEARN · GROW · BUILD</span>
            </div>
        </section>

        <form class="learner-search" action="{{ route('search') }}" method="GET" role="search">
            <span class="learner-search-icon" aria-hidden="true">⌕</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search courses, lessons, and resources…" aria-label="Search learning resources">
            <button type="submit">Search</button>
        </form>

        @include('dashboard.partials.continue')

        <section class="learner-section" aria-labelledby="learning-overview-title">
            <div class="learner-section-heading">
                <div>
                    <span class="learner-section-kicker">AT A GLANCE</span>
                    <h2 id="learning-overview-title">Your learning overview</h2>
                    <p>Explore the resources available across Mantiq.</p>
                </div>
            </div>

            <div class="learner-stats-grid">
                <article class="learner-stat-card">
                    <span class="learner-stat-icon learner-stat-icon-tech">
                        <img src="{{ asset('images/mantiq/tech-track.svg') }}" alt="">
                    </span>
                    <span class="learner-stat-value">{{ $techContents->count() }}</span>
                    <span class="learner-stat-label">Tech resources</span>
                </article>

                <article class="learner-stat-card">
                    <span class="learner-stat-icon learner-stat-icon-business">
                        <img src="{{ asset('images/mantiq/b2b-route.svg') }}" alt="">
                    </span>
                    <span class="learner-stat-value">{{ $businessContents->count() }}</span>
                    <span class="learner-stat-label">Business resources</span>
                </article>

                <article class="learner-stat-card">
                    <span class="learner-stat-icon learner-stat-icon-podcast">
                        <img src="{{ asset('images/mantiq/buildcast.svg') }}" alt="">
                    </span>
                    <span class="learner-stat-value">{{ $podcasts->count() }}</span>
                    <span class="learner-stat-label">Podcast episodes</span>
                </article>
            </div>
        </section>

        <section class="learner-section" id="learning-paths" aria-labelledby="learning-paths-title">
            <div class="learner-section-heading learner-section-heading-row">
                <div>
                    <span class="learner-section-kicker">FIND YOUR NEXT STEP</span>
                    <h2 id="learning-paths-title">Explore learning paths</h2>
                    <p>Choose an area and start learning at your own pace.</p>
                </div>
            </div>

            <div class="learner-path-grid">
                <article class="learner-path-card learner-path-tech">
                    <div class="learner-path-topline">
                        <span class="learner-path-icon">
                            <img src="{{ asset('images/mantiq/tech-track.svg') }}" alt="">
                        </span>
                        <span class="learner-path-count">{{ $techContents->count() }} resources</span>
                    </div>
                    <h3>Tech Track</h3>
                    <p>Build practical technology skills through technical courses, lessons, and learning resources.</p>
                    <a href="{{ route('learning.index', ['track' => 'tech']) }}" class="learner-path-link">
                        Explore Tech Track <span aria-hidden="true">→</span>
                    </a>
                </article>

                <article class="learner-path-card learner-path-business">
                    <div class="learner-path-topline">
                        <span class="learner-path-icon">
                            <img src="{{ asset('images/mantiq/b2b-route.svg') }}" alt="">
                        </span>
                        <span class="learner-path-count">{{ $businessContents->count() }} resources</span>
                    </div>
                    <h3>B2B Route</h3>
                    <p>Develop business knowledge, professional skills, and an entrepreneurial mindset.</p>
                    <a href="{{ route('learning.index', ['track' => 'business']) }}" class="learner-path-link">
                        Explore B2B Route <span aria-hidden="true">→</span>
                    </a>
                </article>

                <article class="learner-path-card learner-path-podcast">
                    <div class="learner-path-topline">
                        <span class="learner-path-icon">
                            <img src="{{ asset('images/mantiq/buildcast.svg') }}" alt="">
                        </span>
                        <span class="learner-path-count">{{ $podcasts->count() }} episodes</span>
                    </div>
                    <h3>BuildCast</h3>
                    <p>Discover conversations, useful perspectives, and ideas through the podcast library.</p>
                    <a href="{{ route('learning.podcasts') }}" class="learner-path-link">
                        Explore podcasts <span aria-hidden="true">→</span>
                    </a>
                </article>
            </div>
        </section>

        <section class="learner-section" aria-labelledby="learner-tools-title">
            <div class="learner-section-heading">
                <div>
                    <span class="learner-section-kicker">HERE TO SUPPORT YOU</span>
                    <h2 id="learner-tools-title">Your learning tools</h2>
                    <p>Get help when you need it and keep track of your achievements.</p>
                </div>
            </div>

            <div class="learner-tools-grid">
                <a href="{{ route('assistant.index') }}" class="learner-tool-card">
                    <span class="learner-tool-icon">✦</span>
                    <span class="learner-tool-copy">
                        <strong>AI Learning Mentor</strong>
                        <small>Ask questions and get help with lessons or learning resources.</small>
                    </span>
                    <span class="learner-tool-arrow" aria-hidden="true">→</span>
                </a>

                <a href="{{ route('certificates.index') }}" class="learner-tool-card">
                    <span class="learner-tool-icon learner-tool-icon-certificate">♧</span>
                    <span class="learner-tool-copy">
                        <strong>My Certificates</strong>
                        <small>View your earned certificates and completed learning milestones.</small>
                    </span>
                    <span class="learner-tool-count">{{ $certificatesCount }}</span>
                </a>
            </div>
        </section>

        <section class="learner-about" id="about-mantiq">
            <div>
                <span class="learner-section-kicker">ABOUT THE PLATFORM</span>
                <h2>Learning that moves you forward.</h2>
                <p>Mantiq brings technical and business learning resources together to help you discover knowledge, develop practical skills, and keep growing.</p>
            </div>
            <span class="learner-about-mark" aria-hidden="true">M</span>
        </section>

        <footer class="learner-footer">
            <span>© {{ date('Y') }} Mantiq</span>
            <span>Learn · Grow · Build</span>
        </footer>
    </main>

    <nav class="dashboard-nav learner-bottom-nav" aria-label="Learner navigation">
        <a href="{{ route('dashboard') }}" class="active" aria-current="page">
            <img class="nav-icon" src="{{ asset('images/mantiq/home.svg') }}" alt="">
            <span>Home</span>
        </a>
        <a href="{{ route('learning.index', ['track' => 'tech']) }}">
            <img class="nav-icon" src="{{ asset('images/mantiq/tech-track.svg') }}" alt="">
            <span>Tech</span>
        </a>
        <a href="{{ route('learning.index', ['track' => 'business']) }}">
            <img class="nav-icon" src="{{ asset('images/mantiq/b2b-route.svg') }}" alt="">
            <span>Business</span>
        </a>
        <a href="{{ route('learning.podcasts') }}">
            <img class="nav-icon" src="{{ asset('images/mantiq/buildcast.svg') }}" alt="">
            <span>Podcast</span>
        </a>
        <a href="#about-mantiq">
            <img class="nav-icon" src="{{ asset('images/mantiq/about-me.svg') }}" alt="">
            <span>About</span>
        </a>
    </nav>
</div>
@endsection
