@if (session('success') || session('error'))
    <div class="container-x" style="padding-top:1.25rem">
        @if (session('success'))
            <div class="alert alert-ok" role="status">✓ <span>{{ __(session('success')) }}</span></div>
        @endif
        @if (session('error'))
            <div class="alert alert-bad" role="alert">⚠ <span>{{ __(session('error')) }}</span></div>
        @endif
    </div>
@endif
