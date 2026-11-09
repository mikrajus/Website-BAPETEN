@props([
    'card',
    'readMoreLabel' => 'Baca Selengkapnya',
])

<div class="bt-card">
    <div class="bt-card-left">
        <a href="{{ $card['url'] }}" class="bt-thumb">
            <img src="{{ $card['thumb'] }}" alt="{{ $card['title'] }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news-thumb.svg') }}'">
        </a>
        <div class="bt-readtime">
            <i class="fa fa-clock-o"></i> {{ $card['read_time'] }}
        </div>
    </div>
    <div class="bt-card-right">
        <div>
            <h4 class="bt-title">
                <a href="{{ $card['url'] }}">{{ $card['title'] }}</a>
            </h4>
            <p class="bt-excerpt">{{ $card['excerpt'] }}</p>
        </div>
        <div class="bt-readmore-wrap">
            <a href="{{ $card['url'] }}" class="bt-readmore">
                {{ $readMoreLabel }} <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

