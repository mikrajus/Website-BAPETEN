@props([
    'badge' => null,
    'title',
    'subtitle' => null,
    'sectionClass' => 'page-hero',
    'badgeClass' => 'hero-badge',
])

<section class="{{ $sectionClass }}">
    <div class="container">
        @if($badge)
            <span class="{{ $badgeClass }}">{{ $badge }}</span>
        @endif
        <h1>{{ $title }}</h1>
        @if($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
    </div>
</section>

