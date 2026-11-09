@extends('layouts.public')

@section('title', 'Publikasi Resmi — BAPETEN')

@push('styles')
<style>
    .pub-hero {
        background: linear-gradient(135deg, #0b3d6b 0%, #072849 100%);
        color: #ffffff;
        padding: 42px 0 38px;
        border-bottom: 4px solid #f59e0b;
    }
    .pub-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.14);
        color: #93c5fd;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 12px;
        border-radius: 99px;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .pub-hero h1 {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 10px;
    }
    .pub-hero p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.85);
        max-width: 760px;
    }

    .pub-tabs-bar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
    }
    .pub-tabs-nav {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding: 12px 0;
    }
    .pub-tab-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #475569;
        white-space: nowrap;
        transition: all 0.15s;
    }
    .pub-tab-link:hover {
        background: #f1f5f9;
        color: var(--bapeten-navy);
    }
    .pub-tab-link.active {
        background: var(--bapeten-navy);
        color: #ffffff;
    }

    .pub-body {
        padding: 34px 0 48px;
        background: #f8fafc;
        min-height: 540px;
    }
    .pub-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        gap: 16px;
        flex-wrap: wrap;
    }
    .pub-count {
        font-size: 13.5px;
        font-weight: 600;
        color: #475569;
    }
    .pub-search-form {
        display: flex;
        gap: 8px;
        width: 100%;
        max-width: 420px;
    }
    .pub-search-form input {
        flex: 1;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-family: inherit;
    }
    .pub-search-form button {
        background: var(--bapeten-navy);
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
    }

    .pub-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .pub-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        gap: 22px;
        align-items: center;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .pub-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
    }
    .pub-thumb {
        width: 220px;
        height: 145px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
        background: #e2e8f0;
    }
    .pub-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .pub-info {
        flex: 1;
    }
    .pub-meta {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 8px;
        flex-wrap: wrap;
    }
    .pub-cat-pill {
        background: #eff6ff;
        color: var(--bapeten-navy);
        font-weight: 800;
        font-size: 11px;
        padding: 3px 10px;
        border-radius: 99px;
        text-transform: uppercase;
    }
    .pub-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.38;
        margin-bottom: 8px;
    }
    .pub-title a:hover {
        color: var(--bapeten-navy);
    }
    .pub-excerpt {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 12px;
    }
    .pub-read {
        font-size: 13px;
        font-weight: 700;
        color: var(--bapeten-navy);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Pagination */
    .pub-pagination {
        margin-top: 28px;
        display: flex;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .pub-page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .pub-page-btn.active {
        background: var(--bapeten-navy);
        color: #ffffff;
        border-color: var(--bapeten-navy);
    }

    @media (max-width: 768px) {
        .pub-card {
            flex-direction: column;
            align-items: stretch;
        }
        .pub-thumb {
            width: 100%;
            height: 190px;
        }
    }
</style>
@endpush

@section('content')

    <!-- ─── HERO BANNER ─────────────────────────────────────────────────── -->
    <section class="pub-hero">
        <div class="container">
            <span class="pub-badge">INFORMASI PUBLIK</span>
            <h1>Publikasi Resmi BAPETEN</h1>
            <p>
                Berita pengawasan terkini, siaran pers resmi, pengumuman, pojok literasi nuklir, serta informasi pengawasan Pembangkit Listrik Tenaga Nuklir (PLTN).
            </p>
        </div>
    </section>

    <!-- ─── CATEGORY TABS ───────────────────────────────────────────────── -->
    <div class="pub-tabs-bar">
        <div class="container">
            <div class="pub-tabs-nav">
                @foreach($kategoriMap as $slug => $meta)
                    <a href="{{ route('public.publikasi', ['kategori' => $slug]) }}"
                       class="pub-tab-link {{ $kategoriSlug === $slug ? 'active' : '' }}">
                        {{ $meta['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ─── MAIN LIST ───────────────────────────────────────────────────── -->
    <section class="pub-body">
        <div class="container">
            <div class="pub-toolbar">
                <div class="pub-count">
                    @if(($locale ?? session('public_locale', 'id')) === 'en')
                        Showing <strong>{{ $posts->count() }}</strong> of <strong>{{ number_format($posts->total()) }}</strong> {{ $activeKategori['label'] }}
                    @else
                        Ditampilkan <strong>{{ $posts->count() }}</strong>, dari <strong>{{ number_format($posts->total()) }}</strong> {{ $activeKategori['label'] }}
                    @endif
                </div>

                <form action="{{ route('public.publikasi') }}" method="GET" class="pub-search-form">
                    <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
                    <input type="text" name="q" value="{{ $q }}" placeholder="{{ ($locale ?? session('public_locale', 'id')) === 'en' ? 'Search in ' . $activeKategori['label'] . '...' : 'Cari dalam ' . $activeKategori['label'] . '...' }}">
                    <button type="submit"><i class="fa fa-search"></i> {{ ($locale ?? session('public_locale', 'id')) === 'en' ? 'Search' : 'Cari' }}</button>
                </form>
            </div>

            <div class="pub-list">
                @forelse($posts as $item)
                    @php
                        $detailUrl = route('public.berita.detail', $item->url ?: $item->id);
                        $tgl = $item->tgl_tayang ? \Carbon\Carbon::parse($item->tgl_tayang)->translatedFormat('d F Y') : '15 Maret 2026';
                    @endphp
                    <article class="pub-card">
                        <a href="{{ $detailUrl }}" class="pub-thumb">
                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->judul }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news.svg') }}'">
                        </a>
                        <div class="pub-info">
                            <div class="pub-meta">
                                <span class="pub-cat-pill">{{ $activeKategori['label'] }}</span>
                                <span><i class="fa fa-calendar-o"></i> {{ $tgl }}</span>
                                <span><i class="fa fa-eye"></i> {{ number_format($item->lihat ?? 0) }} dilihat</span>
                            </div>
                            <h2 class="pub-title">
                                <a href="{{ $detailUrl }}">{{ $item->judul }}</a>
                            </h2>
                            <p class="pub-excerpt">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->abstrak ?: $item->konten), 210) }}
                            </p>
                            <a href="{{ $detailUrl }}" class="pub-read">
                                Baca Selengkapnya <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div style="background:#fff;padding:40px;border-radius:12px;text-align:center;color:#64748b;">
                        Tidak ditemukan artikel untuk pencarian <strong>"{{ $q }}"</strong>.
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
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

