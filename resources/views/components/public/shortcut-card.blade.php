@props(['item'])

<a href="{{ $item['url'] }}"
   @if(!empty($item['external'])) target="_blank" rel="noopener" @endif
   class="sc-card">
    @if(!empty($item['image']))
        <div class="sc-logo-wrap">
            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="sc-icon-img">
        </div>
    @else
        <div class="sc-icon {{ $item['tone'] ?? '' }}">
            @if(!empty($item['icon']))
                <i class="fa {{ $item['icon'] }}"></i>
            @else
                {{ $item['text'] }}
            @endif
        </div>
    @endif
    <div class="sc-name">{{ $item['name'] }}</div>
</a>
