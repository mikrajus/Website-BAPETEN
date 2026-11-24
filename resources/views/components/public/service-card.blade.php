@props(['card'])

<div class="srv-card {{ !empty($card['emergency']) ? 'emergency' : '' }}">
    <div class="srv-card-body">
        <div class="srv-top-row">
            <div class="srv-icon-gold">
                @if(!empty($card['image']))
                    <img src="{{ $card['image'] }}" alt="{{ $card['badge'] }}" class="srv-icon-img">
                @else
                    <i class="fa {{ $card['icon'] }}"></i>
                @endif
            </div>
            <span class="srv-pill-gold">{{ $card['badge'] }}</span>
        </div>
        <h3>{{ $card['title'] }}</h3>
        <p class="srv-desc">{{ $card['desc'] }}</p>
    </div>

    @if(!empty($card['emergency']))
        <button type="button" class="srv-footer-link" onclick="openEmergencyModal()">
            <span>{{ $card['cta'] }}</span>
            <i class="fa fa-arrow-circle-o-right"></i>
        </button>
    @else
        <a href="{{ $card['url'] }}"
           @if(!empty($card['external'])) target="_blank" rel="noopener" @endif
           class="srv-footer-link">
            <span>{{ $card['cta'] }}</span>
            <i class="fa fa-arrow-circle-o-right"></i>
        </a>
    @endif
</div>

