{{-- Halaman Detail Berita (/berita/{slug}) --}}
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

            @php
                $galleryImages = $post->image_news_urls;
                if ($galleryImages === []) {
                    $galleryImages = [$post->image_news_url];
                }
                $hasMultiGallery = count($galleryImages) > 1;
            @endphp

            <article class="detail-card" data-read-tracker-post="{{ $post->id }}">
                <div class="detail-hero-gallery" @if($hasMultiGallery) data-detail-gallery tabindex="0" @endif>
                    <div class="detail-hero-img">
                        <img src="{{ $galleryImages[0] }}"
                             alt="{{ $post->judul }}"
                             data-detail-gallery-main
                             onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news.svg') }}'">

                        @if($hasMultiGallery)
                            <button type="button"
                                    class="detail-gallery-nav prev"
                                    data-detail-gallery-prev
                                    aria-label="{{ ($isEn ?? false) ? 'Previous image' : 'Gambar sebelumnya' }}">
                                <i class="fa fa-angle-left" aria-hidden="true"></i>
                            </button>
                            <button type="button"
                                    class="detail-gallery-nav next"
                                    data-detail-gallery-next
                                    aria-label="{{ ($isEn ?? false) ? 'Next image' : 'Gambar berikutnya' }}">
                                <i class="fa fa-angle-right" aria-hidden="true"></i>
                            </button>
                        @endif
                    </div>

                    @if($hasMultiGallery)
                        <div class="detail-gallery-thumbs" role="tablist" aria-label="{{ ($isEn ?? false) ? 'News photo gallery' : 'Galeri foto berita' }}">
                            @foreach($galleryImages as $idx => $imgUrl)
                                <button type="button"
                                        class="detail-gallery-thumb {{ $idx === 0 ? 'active' : '' }}"
                                        data-detail-gallery-thumb="{{ $idx }}"
                                        data-src="{{ $imgUrl }}"
                                        aria-label="{{ ($isEn ?? false) ? 'Show image ' . ($idx + 1) : 'Tampilkan gambar ' . ($idx + 1) }}"
                                        aria-current="{{ $idx === 0 ? 'true' : 'false' }}">
                                    <img src="{{ $imgUrl }}"
                                         alt="{{ $post->judul }} ({{ $idx + 1 }})"
                                         onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news-thumb.svg') }}'">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="detail-meta-bar">
                    <div class="detail-meta-left">
                        <span><i class="fa fa-calendar-o"></i> {{ $post->formatted_date }}</span>
                        <span><i class="fa fa-building-o"></i> BHKK BAPETEN</span>
                        <span><i class="fa fa-eye"></i> {{ $post->formatted_views }} {{ ($isEn ?? false) ? 'views' : 'dilihat' }}</span>
                    </div>
                    <div class="detail-listen-wrap">
                        <button type="button" class="btn-listen-article" onclick="speakArticle(this)" aria-pressed="false">
                            <i class="fa fa-volume-up" aria-hidden="true"></i> {{ ($isEn ?? false) ? 'Listen' : 'Dengarkan' }}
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
