@props(['content'])
@php $cover = $content->cover_url; $lessons = $content->lessons_count ?? null; @endphp
<a href="{{ route('learning.show', $content) }}" class="card card-hover course-card">
    <div class="course-cover">
        @if ($cover)
            <img src="{{ $cover }}" alt="" loading="lazy">
        @else
            <div class="ph">{{ $content->track === 'business' ? '💼' : '💻' }}</div>
        @endif
        @if ($content->category)<span class="badge badge-dark">{{ $content->category->display_name }}</span>@endif
        <div class="play"><i>▶</i></div>
    </div>
    <div class="course-body">
        <div class="course-title">{{ $content->display_title }}</div>
        <div class="muted sm" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $content->display_description }}</div>
        <div class="course-meta">
            @if ($lessons !== null)<span>📖 {{ $lessons }} {{ __('lessons') }}</span>@endif
            @if ($content->duration_minutes)<span>⏱ {{ $content->duration_minutes }} {{ __('min') }}</span>@endif
            @if ($content->level)<span>📶 {{ __(ucfirst($content->level)) }}</span>@endif
        </div>
        <div class="course-foot">
            <span class="price {{ $content->is_free ? 'free' : '' }}">{{ money($content->price) }}</span>
            <span class="btn btn-ghost btn-sm">{{ __('View course') }}</span>
        </div>
    </div>
</a>
