@props([
    'title' => null,
    'size' => 'lg',
])

<div {{ $attributes->merge(['class' => 'box box-admin-panel']) }}>
    @if ($title)
        <h1 class="{{ $size === 'sm' ? 'box-page-title-sm' : 'box-page-title' }}">{{ $title }}</h1>
    @endif
    {{ $slot }}
</div>
