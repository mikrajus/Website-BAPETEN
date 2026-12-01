{{-- Halaman Publikasi & Berita (/publikasi) --}}
@extends('layouts.public')

@section('title', 'Publikasi Resmi — BAPETEN')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/portal-profil.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/portal-publikasi.css') }}">
@endpush

@section('content')
    <x-public.breadcrumb
        :items="[['label' => ($isEn ?? false) ? 'Publications' : 'Publikasi', 'url' => route('public.publikasi')]]"
        :current="$activeKategori['label']"
    />

    <section class="pub-page-wrap">
        <div class="container">
            <div class="pub-intro">
                <h1 class="pub-main-title">
                    {{ ($isEn ?? false) ? 'Official BAPETEN Publications' : 'Publikasi Resmi BAPETEN' }}
                </h1>
                <p class="pub-main-subtitle">
                    {{ ($isEn ?? false)
                        ? 'Integrated channel of official news, press releases, and announcements of the Nuclear Energy Regulatory Agency'
                        : 'Kanal terpadu berita, siaran pers, dan pengumuman resmi Badan Pengawas Tenaga Nuklir' }}
                </p>
            </div>

            @php
                $pubPills = ! empty($pillItems) ? $pillItems : collect($kategoriMap)->map(fn ($item, $slugKey) => [
                    'key' => $slugKey,
                    'label' => $item['label'],
                    'url' => $item['url'],
                    'external' => false,
                    'is_pane' => true,
                    'children' => [],
                ])->values()->all();
            @endphp

            <div class="pub-tabbar-box" role="tablist" aria-label="Kategori Publikasi">
                @foreach($pubPills as $pillItem)
                    @php
                        $isActivePill = ! empty($pillItem['is_pane']) && $kategoriSlug === $pillItem['key'];
                        $pillUrl = ($pillItem['url'] ?? '#') !== '#'
                            ? $pillItem['url']
                            : ($pillItem['children'][0]['url'] ?? '#');
                        $isExternal = ! empty($pillItem['external'])
                            || (($pillItem['url'] ?? '#') === '#' && ! empty($pillItem['children'][0]['external']));
                    @endphp
                    <a href="{{ $pillUrl }}"
                       class="pub-tab-pill {{ $isActivePill ? 'active' : '' }}"
                       @if($isExternal) target="_blank" rel="noopener" @endif>
                        <span>{{ $pillItem['label'] }}</span>
                        @if($isExternal)
                            <i class="fa fa-external-link pub-tab-ext-icon" aria-hidden="true"></i>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="pub-search-box">
                <form action="{{ route('public.publikasi') }}" method="GET" class="pub-search-inline-form">
                    <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
                    <div class="pub-search-input-wrap">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="text"
                               name="q"
                               value="{{ $q }}"
                               placeholder="{{ ($isEn ?? false) ? 'Search in ' . strtolower($activeKategori['label']) : 'Cari dalam ' . strtolower($activeKategori['label']) }}"
                               aria-label="Cari dalam {{ strtolower($activeKategori['label']) }}">
                    </div>
                </form>
            </div>

            <div class="pub-result-count">
                @if($isEn ?? false)
                    Showing {{ $posts->count() }}, of {{ number_format($posts->total(), 0, ',', '') }} {{ strtolower($activeKategori['label']) }}
                @else
                    Ditampilkan {{ $posts->count() }}, dari {{ number_format($posts->total(), 0, ',', '') }} {{ strtolower($activeKategori['label']) }}
                @endif
            </div>

            <div class="pub-row-list">
                @forelse($posts as $item)
                    <article class="pub-row-item">
                        <h2 class="pub-row-title">
                            <a href="{{ $item->detail_url }}">{{ $item->judul }}</a>
                        </h2>
                        <div class="pub-row-meta">
                            <span class="pub-row-meta-item">
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                <span>{{ $item->formatted_date }}</span>
                            </span>
                            <span class="pub-row-meta-sep">|</span>
                            <span class="pub-row-meta-item">{{ $activeKategori['label'] }}</span>
                            <span class="pub-row-meta-sep">|</span>
                            <span class="pub-row-meta-item">
                                <i class="fa fa-eye" aria-hidden="true"></i>
                                <span>{{ $item->formatted_views }} {{ ($isEn ?? false) ? 'views' : 'dilihat' }}</span>
                            </span>
                        </div>
                    </article>
                @empty
                    <div class="pub-empty-box">
                        @if($q !== '')
                            {{ ($isEn ?? false) ? 'No articles found for' : 'Tidak ditemukan artikel untuk pencarian' }}
                            <strong>"{{ $q }}"</strong>.
                        @else
                            {{ ($isEn ?? false) ? 'No publications available in this category yet.' : 'Belum ada data publikasi pada kategori ini.' }}
                        @endif
                    </div>
                @endforelse
            </div>

            @if($posts->lastPage() > 1)
                @php
                    $currentPage = $posts->currentPage();
                    $lastPage = $posts->lastPage();
                    $windowSize = 10;
                    $startPage = max(1, min($currentPage - 4, $lastPage - $windowSize + 1));
                    $endPage = min($lastPage, $startPage + $windowSize - 1);
                @endphp
                <nav class="pub-pagination" aria-label="Paginasi Publikasi">
                    @if($currentPage > 1)
                        <a href="{{ $posts->previousPageUrl() }}" class="pub-page-arrow" aria-label="Halaman Sebelumnya">
                            <i class="fa fa-long-arrow-left" aria-hidden="true"></i>
                        </a>
                    @else
                        <span class="pub-page-arrow is-disabled" aria-hidden="true">
                            <i class="fa fa-long-arrow-left"></i>
                        </span>
                    @endif

                    @for($p = $startPage; $p <= $endPage; $p++)
                        <a href="{{ $posts->url($p) }}"
                           class="pub-page-num {{ $p === $currentPage ? 'active' : '' }}">
                            {{ $p }}
                        </a>
                    @endfor

                    @if($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}" class="pub-page-arrow" aria-label="Halaman Berikutnya">
                            <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                        </a>
                    @else
                        <span class="pub-page-arrow is-disabled" aria-hidden="true">
                            <i class="fa fa-long-arrow-right"></i>
                        </span>
                    @endif
                </nav>
            @endif
        </div>
    </section>
@endsection
