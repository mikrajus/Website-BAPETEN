@extends('layouts.public')

@section('title', $post->judul . ' — BAPETEN')

@push('styles')
<style>
    .detail-section {
        padding: 34px 0 48px;
        background: #f8fafc;
    }
    .detail-breadcrumb {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .detail-breadcrumb a {
        color: var(--bapeten-navy);
        font-weight: 600;
    }
    .detail-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 32px 36px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
        margin-bottom: 36px;
    }
    .detail-hero-img {
        width: 100%;
        max-height: 460px;
        border-radius: 12px;
        overflow: hidden;
        background: #0b3d6b;
        margin-bottom: 20px;
    }
    .detail-hero-img img {
        width: 100%;
        height: 440px;
        object-fit: cover;
    }
    .detail-meta-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 16px;
        margin-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #64748b;
    }
    .detail-meta-left {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .detail-title {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
        margin-bottom: 22px;
    }
    .detail-content {
        font-size: 15px;
        color: #334155;
        line-height: 1.82;
    }
    .detail-content p {
        margin-bottom: 16px;
    }
    .detail-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 12px 0;
    }

    /* Berita Lainnya 4-card grid (Page 21 PDF) */
    .related-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .related-header h3 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
    }
    .related-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }
    .rel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .rel-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
    }
    .rel-thumb {
        height: 140px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .rel-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .rel-body {
        padding: 14px 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .rel-date {
        font-size: 11.5px;
        color: #64748b;
        margin-bottom: 6px;
    }
    .rel-title {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.4;
    }
    .rel-title a:hover {
        color: var(--bapeten-navy);
    }

    @media (max-width: 900px) {
        .related-grid { grid-template-columns: repeat(2, 1fr); }
        .detail-card { padding: 20px; }
        .detail-title { font-size: 22px; }
    }
    @media (max-width: 560px) {
        .related-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <section class="detail-section">
        <div class="container">
            <div class="detail-breadcrumb">
                <a href="{{ route('public.home') }}">Beranda</a>
                <span>/</span>
                <a href="{{ route('public.publikasi') }}">Publikasi</a>
                <span>/</span>
                <span>Detail Berita</span>
            </div>

            <article class="detail-card">
                <div class="detail-hero-img">
                    <img src="{{ $post->image_news_url }}" alt="{{ $post->judul }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news.svg') }}'">
                </div>

                <div class="detail-meta-bar">
                    <div class="detail-meta-left">
                        <span><i class="fa fa-calendar-o"></i> {{ $post->tgl_tayang ? \Carbon\Carbon::parse($post->tgl_tayang)->translatedFormat('d F Y') : '17 Maret 2026' }}</span>
                        <span><i class="fa fa-building-o"></i> BHKK BAPETEN</span>
                        <span><i class="fa fa-eye"></i> {{ number_format($post->lihat ?? 1) }} dilihat</span>
                    </div>
                    <div style="display:flex;gap:8px;">
                        <button type="button" onclick="speakArticle()" style="background:#f1f5f9;border:1px solid #cbd5e1;padding:6px 12px;border-radius:7px;font-size:12px;font-weight:700;cursor:pointer;">
                            <i class="fa fa-volume-up"></i> Dengarkan
                        </button>
                    </div>
                </div>

                <h1 class="detail-title" id="articleTitle">{{ $post->judul }}</h1>

                <div class="detail-content" id="articleBody">
                    @if($post->konten)
                        {!! $post->konten !!}
                    @else
                        <p>{{ $post->abstrak }}</p>
                    @endif
                </div>
            </article>

            <!-- Berita Lainnya (Page 21 PDF) -->
            <div class="related-header">
                <h3>Berita Lainnya</h3>
                <a href="{{ route('public.publikasi') }}" style="font-size:13px;font-weight:700;color:var(--bapeten-navy);">Lihat Semua <i class="fa fa-arrow-right"></i></a>
            </div>
            <div class="related-grid">
                @foreach($beritaLainnya as $rel)
                    @php
                        $rUrl = route('public.berita.detail', $rel->url ?: $rel->id);
                    @endphp
                    <div class="rel-card">
                        <a href="{{ $rUrl }}" class="rel-thumb">
                            <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->judul }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news-thumb.svg') }}'">
                        </a>
                        <div class="rel-body">
                            <div>
                                <div class="rel-date">{{ $rel->tgl_tayang ? \Carbon\Carbon::parse($rel->tgl_tayang)->translatedFormat('d M Y') : '14 Mar 2026' }}</div>
                                <h4 class="rel-title">
                                    <a href="{{ $rUrl }}">{{ \Illuminate\Support\Str::limit($rel->judul, 75) }}</a>
                                </h4>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function speakArticle() {
        if (!('speechSynthesis' in window)) return;
        const title = document.getElementById('articleTitle')?.innerText || '';
        const body = document.getElementById('articleBody')?.innerText || '';
        window.speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(title + '. ' + body.substring(0, 600));
        u.lang = 'id-ID';
        window.speechSynthesis.speak(u);
    }
</script>
@endpush

