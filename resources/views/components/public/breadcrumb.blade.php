@props([
    'items' => [],
    'current' => '',
])

<nav class="page-breadcrumb" aria-label="Breadcrumb">
    <div class="container page-breadcrumb-inner">
        @foreach($items as $item)
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
            <span class="page-breadcrumb-sep">/</span>
        @endforeach
        <span class="page-breadcrumb-current" id="breadcrumbCurrent">{{ $current }}</span>
    </div>
</nav>

