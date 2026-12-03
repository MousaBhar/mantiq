@props(['icon' => '📭', 'title', 'text' => null])
<div class="card empty">
    <div class="ico">{{ $icon }}</div>
    <h3>{{ $title }}</h3>
    @if ($text)<p class="mt-2">{{ $text }}</p>@endif
    <div class="mt-4">{{ $slot }}</div>
</div>
