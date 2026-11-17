{{--
    Halaman Publik: Publikasi Resmi & Berita (/publikasi)
    Menampilkan daftar artikel berdasarkan kategori, pencarian kata kunci, dan paginasi.
--}}
@extends('layouts.public')

@section('title', 'Publikasi Resmi — BAPETEN')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/portal-publikasi.css') }}">
@endpush

@section('content')
    <x-public.page-hero
        badge="INFORMASI PUBLIK"
        title="Publikasi Resmi BAPETEN"
        subtitle="Berita pengawasan terkini, siaran pers resmi, pengumuman, pojok literasi nuklir, serta informasi pengawasan Pembangkit Listrik Tenaga Nuklir (PLTN)."
        section-class="pub-hero"
        badge-class="pub-badge"
    />

    <x-public.tab-bar
        :tabs="$kategoriMap"
        :active="$kategoriSlug"
        bar-class="pub-tabs-bar"
        nav-class="pub-tabs-nav"
        btn-class="pub-tab-link"
    />

    <section class="pub-body">
        <div class="container">
            <div class="pub-toolbar">
                <div class="pub-count">
                    @if($isEn ?? false)
                        Showing <strong>{{ $posts->count() }}</strong> of <strong>{{ number_format($posts->total()) }}</strong> {{ $activeKategori['label'] }}
                    @else
                        Ditampilkan <strong>{{ $posts->count() }}</strong>, dari <strong>{{ number_format($posts->total()) }}</strong> {{ $activeKategori['label'] }}
                    @endif
                </div>

                <form action="{{ route('public.publikasi') }}" method="GET" class="pub-search-form">
                    <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
                    <input type="text" name="q" value="{{ $q }}" placeholder="{{ ($isEn ?? false) ? 'Search in ' . $activeKategori['label'] . '...' : 'Cari dalam ' . $activeKategori['label'] . '...' }}">
                    <button type="submit"><i class="fa fa-search"></i> {{ ($isEn ?? false) ? 'Search' : 'Cari' }}</button>
                </form>
            </div>

            <div class="pub-list">
                @forelse($posts as $item)
                    <article class="pub-card">
                        <a href="{{ $item->detail_url }}" class="pub-thumb">
                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->judul }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news.svg') }}'">
                        </a>
                        <div class="pub-info">
                            <div class="pub-meta">
                                <span class="pub-cat-pill">{{ $activeKategori['label'] }}</span>
                                <span><i class="fa fa-calendar-o"></i> {{ $item->formatted_date }}</span>
                                <span><i class="fa fa-eye"></i> {{ $item->formatted_views }} dilihat</span>
                            </div>
                            <h2 class="pub-title">
                                <a href="{{ $item->detail_url }}">{{ $item->judul }}</a>
                            </h2>
                            <p class="pub-excerpt">{{ $item->excerpt }}</p>
                            <a href="{{ $item->detail_url }}" class="pub-read">
                                Baca Selengkapnya <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="pub-empty-box">
                        Tidak ditemukan artikel untuk pencarian <strong>"{{ $q }}"</strong>.
                    </div>
                @endforelse
            </div>

            @if($posts->lastPage() > 1)
                <div class="pub-pagination">
                    @if($posts->currentPage() > 1)
                        <a href="{{ $posts->previousPageUrl() }}" class="pub-page-btn">&laquo; Sebelumnya</a>
                    @endif
                    @for($p = max(1, $posts->currentPage() - 2); $p <= min($posts->lastPage(), $posts->currentPage() + 2); $p++)
                        <a href="{{ $posts->url($p) }}" class="pub-page-btn {{ $p === $posts->currentPage() ? 'active' : '' }}">{{ $p }}</a>
                    @endfor
                    @if($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}" class="pub-page-btn">Berikutnya &raquo;</a>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
