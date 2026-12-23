{{-- Halaman Publikasi & Berita (/publikasi) --}}
@extends('layouts.public')

@section('title', __('portal.publikasi.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-profil.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-publikasi.css') }}">
@endpush

@section('content')
    <x-public.breadcrumb
        :items="[['label' => __('portal.nav.publications'), 'url' => route('public.publikasi')]]"
        :current="$activeKategori['label']"
    />

    <section class="pub-page-wrap">
        <div class="container">
            <div class="pub-intro">
                <h1 class="pub-main-title">
                    {{ __('portal.publikasi.main_title') }}
                </h1>
                <p class="pub-main-subtitle">
                    {{ __('portal.publikasi.main_subtitle') }}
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

            <div class="pub-tabbar-box" role="tablist" aria-label="{{ __('portal.publikasi.tab_aria') }}">
                @foreach($pubPills as $pillItem)
                    @php
                        $isActivePill = ! empty($pillItem['is_pane']) && $kategoriSlug === $pillItem['key'];
                        $hasDropdownChildren = ! empty($pillItem['children']);
                        $hasRealUrl = ($pillItem['url'] ?? '#') !== '#';
                    @endphp

                    @if($hasDropdownChildren)
                        <div class="pub-tab-dropdown">
                            @if($hasRealUrl)
                                <a href="{{ $pillItem['url'] }}"
                                   class="pub-tab-pill pub-tab-dropdown-trigger {{ $isActivePill ? 'active' : '' }}"
                                   aria-haspopup="true"
                                   @if(!empty($pillItem['external'])) target="_blank" rel="noopener" @endif>
                                    <span>{{ $pillItem['label'] }}</span>
                                    <i class="fa fa-angle-down pub-tab-caret" aria-hidden="true"></i>
                                </a>
                            @else
                                <button type="button" class="pub-tab-pill pub-tab-dropdown-trigger" aria-haspopup="true">
                                    <span>{{ $pillItem['label'] }}</span>
                                    <i class="fa fa-angle-down pub-tab-caret" aria-hidden="true"></i>
                                </button>
                            @endif
                            <div class="pub-tab-dropdown-menu" role="menu">
                                @foreach($pillItem['children'] as $childLink)
                                    <a href="{{ $childLink['url'] }}"
                                       class="pub-tab-dropdown-item"
                                       role="menuitem"
                                       @if(!empty($childLink['external'])) target="_blank" rel="noopener" @endif>
                                        <span>{{ $childLink['label'] }}</span>
                                        @if(!empty($childLink['external']))
                                            <i class="fa fa-external-link" aria-hidden="true"></i>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $pillItem['url'] }}"
                           class="pub-tab-pill {{ $isActivePill ? 'active' : '' }}"
                           @if(!empty($pillItem['external'])) target="_blank" rel="noopener" @endif>
                            <span>{{ $pillItem['label'] }}</span>
                            @if(!empty($pillItem['external']))
                                <i class="fa fa-external-link pub-tab-ext-icon" aria-hidden="true"></i>
                            @endif
                        </a>
                    @endif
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
                               placeholder="{{ __('portal.publikasi.search_placeholder', ['category' => strtolower($activeKategori['label'])]) }}"
                               aria-label="{{ __('portal.publikasi.search_placeholder', ['category' => strtolower($activeKategori['label'])]) }}">
                    </div>
                </form>
            </div>

            <div class="pub-result-count">
                {{ __('portal.publikasi.showing_count', [
                    'count' => $posts->count(),
                    'total' => number_format($posts->total(), 0, ',', ''),
                    'category' => strtolower($activeKategori['label']),
                ]) }}
            </div>

            <div class="pub-row-list">
                @forelse($posts as $item)
                    <article class="pub-row-item">
                        <h2 class="pub-row-title">
                            <a href="{{ $item->detail_url }}">{{ $item->display_judul }}</a>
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
                                <span>{{ $item->formatted_views }} {{ __('portal.publikasi.views_suffix') }}</span>
                            </span>
                        </div>
                    </article>
                @empty
                    <div class="pub-empty-box">
                        @if($q !== '')
                            {{ __('portal.publikasi.empty_search') }}
                            <strong>"{{ $q }}"</strong>.
                        @else
                            {{ __('portal.publikasi.empty_category') }}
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
                <nav class="pub-pagination" aria-label="{{ __('portal.publikasi.pagination_aria') }}">
                    @if($currentPage > 1)
                        <a href="{{ $posts->previousPageUrl() }}" class="pub-page-arrow" aria-label="{{ __('portal.publikasi.prev_page') }}">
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
                        <a href="{{ $posts->nextPageUrl() }}" class="pub-page-arrow" aria-label="{{ __('portal.publikasi.next_page') }}">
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
