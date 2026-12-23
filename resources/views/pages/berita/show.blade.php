{{-- Halaman Detail Berita (/berita/{slug}) --}}
@extends('layouts.public')

@section('title', ($post->display_judul !== '' ? ($post->display_judul . ' — ') : '') . 'BAPETEN')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-publikasi.css') }}">
@endpush

@section('content')
    <section class="detail-section">
        <div class="container">
            <div class="detail-breadcrumb">
                <a href="{{ route('public.home') }}">{{ __('portal.nav.home') }}</a>
                <span>/</span>
                <a href="{{ route('public.publikasi') }}">{{ __('portal.nav.publications') }}</a>
                <span>/</span>
                <span>{{ __('portal.detail.breadcrumb_detail') }}</span>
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
                             alt="{{ $post->display_judul }}"
                             data-detail-gallery-main
                             onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news.svg') }}'">

                        @if($hasMultiGallery)
                            <button type="button"
                                    class="detail-gallery-nav prev"
                                    data-detail-gallery-prev
                                    aria-label="{{ __('portal.detail.prev_image') }}">
                                <i class="fa fa-angle-left" aria-hidden="true"></i>
                            </button>
                            <button type="button"
                                    class="detail-gallery-nav next"
                                    data-detail-gallery-next
                                    aria-label="{{ __('portal.detail.next_image') }}">
                                <i class="fa fa-angle-right" aria-hidden="true"></i>
                            </button>
                        @endif
                    </div>

                    @if($hasMultiGallery)
                        <div class="detail-gallery-thumbs" role="tablist" aria-label="{{ __('portal.detail.gallery_aria') }}">
                            @foreach($galleryImages as $idx => $imgUrl)
                                <button type="button"
                                        class="detail-gallery-thumb {{ $idx === 0 ? 'active' : '' }}"
                                        data-detail-gallery-thumb="{{ $idx }}"
                                        data-src="{{ $imgUrl }}"
                                        aria-label="{{ __('portal.detail.show_image', ['number' => $idx + 1]) }}"
                                        aria-current="{{ $idx === 0 ? 'true' : 'false' }}">
                                    <img src="{{ $imgUrl }}"
                                         alt="{{ $post->display_judul }} ({{ $idx + 1 }})"
                                         onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news-thumb.svg') }}'">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="detail-meta-bar">
                    <div class="detail-meta-left">
                        <span><i class="fa fa-calendar-o"></i> {{ $post->formatted_date }}</span>
                        <span><i class="fa fa-building-o"></i> {{ $post->sumber ?: 'BHKK BAPETEN' }}</span>
                        <span><i class="fa fa-eye"></i> {{ $post->formatted_views }} {{ __('portal.detail.views_suffix') }}</span>
                    </div>
                    <div class="detail-listen-wrap">
                        <button type="button" class="btn-listen-article" onclick="speakArticle(this)" aria-pressed="false">
                            <i class="fa fa-volume-up" aria-hidden="true"></i> {{ __('portal.detail.listen') }}
                        </button>
                    </div>
                </div>

                <h1 class="detail-title" id="articleTitle">{{ $post->display_judul }}</h1>

                <div class="detail-content" id="articleBody">
                    @if($post->display_konten !== '')
                        {!! \App\Support\Html::clean($post->display_konten) !!}
                    @elseif($post->display_abstrak !== '')
                        <p>{{ \App\Support\Html::plain($post->display_abstrak) }}</p>
                    @endif
                </div>
            </article>

            <x-public.related-posts :posts="$beritaLainnya" :show-all-link="true" />
        </div>
    </section>
@endsection
