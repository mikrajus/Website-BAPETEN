@props([
    'posts',
    'showAllLink' => false,
])

@if($showAllLink)
    <div class="related-header">
        <h3>Berita Lainnya</h3>
        <a href="{{ route('public.publikasi') }}" class="related-all-link">
            Lihat Semua <i class="fa fa-arrow-right"></i>
        </a>
    </div>
@else
    <h3 class="related-heading-simple">Berita Lainnya</h3>
@endif

<div class="related-grid">
    @foreach($posts as $rel)
        <div class="rel-card">
            <a href="{{ $rel->detail_url }}" class="rel-thumb">
                <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->judul }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news-thumb.svg') }}'">
            </a>
            <div class="rel-body">
                <div>
                    <div class="rel-date">{{ $rel->short_date }}</div>
                    <h4 class="rel-title">
                        <a href="{{ $rel->detail_url }}">{{ $rel->short_title }}</a>
                    </h4>
                </div>
            </div>
        </div>
    @endforeach
</div>
