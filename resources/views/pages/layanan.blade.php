{{-- Halaman Layanan Publik (/layanan-publik) --}}
@extends('layouts.public')

@section('title', __('portal.layanan.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-profil.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-layanan.css') }}">
@endpush

@section('content')
    @php
        $layananPills = ! empty($pillItems) ? $pillItems : collect($layananData['tabs'])->map(fn ($item, $key) => [
            'key' => $key,
            'label' => $item['label'],
            'url' => route('public.layanan', ['tab' => $key]),
            'external' => false,
            'is_pane' => true,
            'children' => [],
        ])->values()->all();
        $activeTabLabel = collect($layananPills)->firstWhere('key', $tab)['label']
            ?? ($layananData['tabs'][$tab]['label'] ?? __('portal.layanan.tabs.perizinan'));
    @endphp

    <x-public.breadcrumb
        :items="[['label' => __('portal.nav.public_services'), 'url' => route('public.layanan')]]"
        :current="$activeTabLabel"
    />

    <section class="lp-page-wrap">
        <div class="container">
            <div class="lp-intro">
                <div class="lp-kicker">
                    {{ strtoupper(__('portal.nav.home')) }} &gt; {{ strtoupper(__('portal.nav.public_services')) }} &gt; <span id="layananKickerCurrent">{{ strtoupper($activeTabLabel) }}</span>
                </div>
                <h1 class="lp-main-title">{{ __('portal.layanan.main_title') }}</h1>
            </div>

            <div class="lp-tabbar-box" role="tablist" aria-label="{{ __('portal.layanan.tab_aria') }}">
                @foreach($layananPills as $pillItem)
                    @if(!empty($pillItem['is_pane']))
                        <button type="button"
                                class="ltab-btn lp-tab-btn {{ $tab === $pillItem['key'] ? 'active' : '' }}"
                                data-tab-label="{{ $pillItem['label'] }}"
                                onclick="switchLayananTab('{{ $pillItem['key'] }}', this)">
                            <span class="lp-tab-label">{{ $pillItem['label'] }}</span>
                        </button>
                    @elseif(!empty($pillItem['children']))
                        <div class="lp-tab-dropdown">
                            @if(($pillItem['url'] ?? '#') !== '#')
                                <a href="{{ $pillItem['url'] }}"
                                   class="lp-tab-btn lp-tab-link"
                                   aria-haspopup="true"
                                   @if(!empty($pillItem['external'])) target="_blank" rel="noopener" @endif>
                                    <span class="lp-tab-label">{{ $pillItem['label'] }}</span>
                                    <i class="fa fa-angle-down lp-tab-caret" aria-hidden="true"></i>
                                </a>
                            @else
                                <button type="button" class="lp-tab-btn lp-tab-link" aria-haspopup="true">
                                    <span class="lp-tab-label">{{ $pillItem['label'] }}</span>
                                    <i class="fa fa-angle-down lp-tab-caret" aria-hidden="true"></i>
                                </button>
                            @endif
                            <div class="lp-tab-dropdown-menu" role="menu">
                                @foreach($pillItem['children'] as $childLink)
                                    <a href="{{ $childLink['url'] }}"
                                       class="lp-tab-dropdown-item"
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
                           class="lp-tab-btn lp-tab-link"
                           @if(!empty($pillItem['external'])) target="_blank" rel="noopener" @endif>
                            <span class="lp-tab-label">{{ $pillItem['label'] }}</span>
                            @if(!empty($pillItem['external']))
                                <i class="fa fa-external-link lp-tab-ext-icon" aria-hidden="true"></i>
                            @endif
                        </a>
                    @endif
                @endforeach
            </div>

            @include('pages.layanan.pane-perizinan')
            @include('pages.layanan.pane-inspeksi')
            @include('pages.layanan.pane-penunjukan')
            @include('pages.layanan.pane-pekerja-radiasi')
            @include('pages.layanan.pane-petugas-ibn')
            @include('pages.layanan.pane-sertifikasi')
        </div>
    </section>
@endsection
