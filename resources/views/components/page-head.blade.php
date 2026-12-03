@props(['title', 'subtitle' => null])
<section class="page-head">
    <div class="container-x">
        {{ $crumbs ?? '' }}
        <h1>{{ $title }}</h1>
        @if ($subtitle)<p>{{ $subtitle }}</p>@endif
        {{ $slot }}
    </div>
</section>
