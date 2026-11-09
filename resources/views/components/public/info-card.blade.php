@props([
    'badge' => null,
    'icon' => null,
    'tone' => null,
    'title',
    'desc',
    'searchable' => false,
    'onclick' => null,
])

<div class="misi-card {{ $searchable ? 'unit-searchable' : '' }} {{ $onclick ? 'is-clickable' : '' }}"
     @if($onclick) onclick="{{ $onclick }}" @endif>
    <div class="misi-num {{ $tone ?? '' }}">
        @if($icon)
            <i class="fa {{ $icon }}"></i>
        @else
            {{ $badge }}
        @endif
    </div>
    <div>
        <div class="info-card-title">{{ $title }}</div>
        <div class="info-card-desc">{{ $desc }}</div>
    </div>
</div>
