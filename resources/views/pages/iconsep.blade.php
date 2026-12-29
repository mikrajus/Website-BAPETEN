{{-- Halaman I-CoNSEP (/i-consep) --}}
@extends('layouts.public')

@section('title', __('portal.iconsep.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-profil.css') }}">
@endpush

@section('content')
    <x-public.breadcrumb
        :items="[]"
        :current="__('portal.iconsep.breadcrumb')"
    />

    {{-- Banner Slider Dinamis dari tabel `slider` --}}
    <section class="hero-slider ic-hero-slider" id="heroSlider">
        @forelse($sliders as $s)
            <div class="hero-slide hero-slide-dynamic {{ $loop->first ? 'active' : '' }}" @if($s->thumb_url) data-bg="{{ $s->thumb_url }}" @endif></div>
        @empty
            <div class="hero-slide active hero-slide-default"></div>
        @endforelse

        @if($sliders->count() > 1)
            <button type="button" class="hero-arrow prev" onclick="moveSlide(-1)" aria-label="{{ __('portal.hero.prev_slide') }}">
                <i class="fa fa-chevron-left"></i>
            </button>
            <button type="button" class="hero-arrow next" onclick="moveSlide(1)" aria-label="{{ __('portal.hero.next_slide') }}">
                <i class="fa fa-chevron-right"></i>
            </button>
        @endif
    </section>

    <section class="ic-page-wrap">
        <div class="container">
            @if(!empty($iconsepData['tabs']))
                <div class="ic-pill-bar" role="tablist" aria-label="{{ __('portal.iconsep.tab_aria') }}">
                    @foreach($iconsepData['tabs'] as $tabKey => $tabItem)
                        <button type="button"
                                class="ic-tab-btn ic-pill-btn {{ $tab === $tabKey ? 'active' : '' }}"
                                onclick="switchIcTab('{{ $tabKey }}', this)">
                            {{ $tabItem['label'] }}
                        </button>
                    @endforeach
                </div>
            @endif

            @foreach($iconsepData['panes'] as $paneKey => $pane)
                <div class="ic-pane {{ $tab === $paneKey ? 'active' : '' }}" id="ic-{{ $paneKey }}">
                    <div class="ic-meta-row">
                        @if(!empty($pane['date']))
                            <span class="ic-meta-date">
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                <span>{{ $pane['date'] }}</span>
                            </span>
                        @endif

                        @if(!empty($pane['unit']))
                            @if(!empty($pane['date']))
                                <span class="ic-meta-sep">|</span>
                            @endif
                            <span class="ic-meta-unit">{{ $pane['unit'] }}</span>
                        @endif

                        @if(!empty($pane['date']) || !empty($pane['unit']))
                            <span class="ic-meta-sep">|</span>
                        @endif
                        <span class="ic-meta-views">
                            <i class="fa fa-eye" aria-hidden="true"></i>
                            <span>{{ $pane['views'] }} {{ __('portal.iconsep.views_suffix') }}</span>
                        </span>
                    </div>

                    @if(!empty($pane['content_html']))
                        <div class="ic-content-card">
                            <div class="ic-db-content">
                                {!! $pane['content_html'] !!}
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach

            @if($beritaLainnya->isNotEmpty())
                <div class="ic-related-section">
                    <h2 class="ic-related-heading">{{ __('portal.iconsep.other_news') }}</h2>
                    <div class="ic-related-grid">
                        @foreach($beritaLainnya as $rel)
                            <article class="ic-rel-card">
                                @if(!empty($rel->thumbnail_url))
                                    <a href="{{ $rel->detail_url }}" class="ic-rel-thumb">
                                        <img src="{{ $rel->thumbnail_url }}"
                                             alt="{{ $rel->display_judul }}">
                                    </a>
                                @endif
                                <div class="ic-rel-body">
                                    <h3 class="ic-rel-title">
                                        <a href="{{ $rel->detail_url }}">{{ $rel->short_title }}</a>
                                    </h3>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
