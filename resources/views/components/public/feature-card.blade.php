@props([
    'icon' => null,
    'title',
    'desc',
])

<div class="f-card">
    <h4>
        @if($icon)
            <i class="fa {{ $icon }}"></i>
        @endif
        {{ $title }}
    </h4>
    <p>{{ $desc }}</p>
</div>

