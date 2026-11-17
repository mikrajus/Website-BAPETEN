{{--
    Halaman Publik: Detail Artikel & Berita (/berita/{slug})
    Menampilkan isi artikel lengkap, pembaca suara (TTS), tombol bagikan, dan berita terkait.
--}}
@extends('layouts.public')

@section('title', $post->judul . ' — BAPETEN')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/portal-publikasi.css') }}">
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
                        <span><i class="fa fa-calendar-o"></i> {{ $post->formatted_date }}</span>
                        <span><i class="fa fa-building-o"></i> BHKK BAPETEN</span>
                        <span><i class="fa fa-eye"></i> {{ $post->formatted_views }} dilihat</span>
                    </div>
                    <div class="detail-listen-wrap">
                        <button type="button" class="btn-listen-article" onclick="speakArticle()">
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

            <x-public.related-posts :posts="$beritaLainnya" :show-all-link="true" />
        </div>
    </section>
@endsection
