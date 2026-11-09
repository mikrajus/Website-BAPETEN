@props(['item'])

<a href="{{ $item['url'] }}"
   @if(!empty($item['external'])) target="_blank" rel="noopener" @endif
   class="sc-card">
    <div class="sc-icon {{ $item['tone'] ?? '' }}">
        @if(!empty($item['icon']))
            <i class="fa {{ $item['icon'] }}"></i>
        @else
            {{ $item['text'] }}
        @endif
    </div>
    <div class="sc-name">{{ $item['name'] }}</div>
</a>
