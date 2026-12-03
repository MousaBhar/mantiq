<footer class="footer">
    <div class="container-x">
        <div class="footer-grid">
            <div>
                <a href="{{ route('home') }}" class="logo" style="color:#fff"><span class="logo-mark">{{ is_rtl() ? 'م' : 'M' }}</span> {{ __('Mantiq') }}</a>
                <p style="margin-top:1rem;max-width:22rem">{{ __('Learn technology and business with structured courses, quizzes and certificates you can verify.') }}</p>
            </div>
            <div>
                <h4>{{ __('Learn') }}</h4>
                <ul>
                    <li><a href="{{ route('learning.index', 'tech') }}">{{ __('Tech') }}</a></li>
                    <li><a href="{{ route('learning.index', 'business') }}">{{ __('Business') }}</a></li>
                    <li><a href="{{ route('learning.podcasts') }}">{{ __('Podcasts') }}</a></li>
                    <li><a href="{{ route('search') }}">{{ __('Search') }}</a></li>
                </ul>
            </div>
            <div>
                <h4>{{ __('Platform') }}</h4>
                <ul>
                    <li><a href="{{ route('pages.about') }}">{{ __('About us') }}</a></li>
                    <li><a href="{{ route('certificates.lookup') }}">{{ __('Verify a certificate') }}</a></li>
                    <li><a href="{{ route('pages.contact') }}">{{ __('Contact us') }}</a></li>
                </ul>
            </div>
            <div>
                <h4>{{ __('Legal') }}</h4>
                <ul>
                    <li><a href="{{ route('pages.terms') }}">{{ __('Terms of use') }}</a></li>
                    <li><a href="{{ route('pages.privacy') }}">{{ __('Privacy policy') }}</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ __('Mantiq') }}. {{ __('All rights reserved.') }}</span>
            <span>{{ __('Made with care in Palestine') }} 🇵🇸</span>
        </div>
    </div>
</footer>
