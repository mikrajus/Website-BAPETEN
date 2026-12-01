@props([
    'card',
    'readMoreLabel' => 'Baca Selengkapnya',
])

<div class="bt-card">
    <div class="bt-card-main">
        <a href="{{ $card['url'] }}" class="bt-thumb">
            <img src="{{ $card['thumb'] }}" alt="{{ $card['title'] }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news-thumb.svg') }}'">
        </a>
        <div class="bt-card-right">
            <h4 class="bt-title">
                <a href="{{ $card['url'] }}">{{ $card['title'] }}</a>
            </h4>
            <p class="bt-excerpt">{{ $card['excerpt'] }}</p>
        </div>
    </div>

    <div class="bt-card-footer">
        <span class="bt-readtime" @if(!empty($card['id'])) data-read-duration-post="{{ $card['id'] }}" @endif>
            <i class="fa fa-clock-o" aria-hidden="true"></i>
            <span data-read-duration-text>{{ ($isEn ?? false) ? 'Read: 0 min' : 'Dibaca: 0 menit' }}</span>
        </span>
        <a href="{{ $card['url'] }}" class="bt-readmore">
            {{ $readMoreLabel }} <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
        </a>
    </div>
</div>
