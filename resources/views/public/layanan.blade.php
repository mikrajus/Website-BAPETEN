{{--
    Halaman Publik: Layanan Publik & Pengawasan Ketenaganukliran (/layanan-publik)
    Mengorkestrasi 6 menu tab utama yang dipisahkan ke dalam file masing-masing:
    1. Perizinan (FRZR & IBN)        -> public.layanan.pane-perizinan
    2. Inspeksi (FRZR & IBN)         -> public.layanan.pane-inspeksi
    3. Penunjukan Sertifikasi        -> public.layanan.pane-penunjukan
    4. Pekerja Radiasi               -> public.layanan.pane-pekerja-radiasi
    5. Petugas IBN                   -> public.layanan.pane-petugas-ibn
    6. Sertifikasi                   -> public.layanan.pane-sertifikasi
--}}
@extends('layouts.public')

@section('title', 'Layanan Publik — BAPETEN')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/portal-profil.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/portal-layanan.css') }}">
@endpush

@section('content')
    @php($activeTabLabel = $layananData['tabs'][$tab]['label'] ?? 'Perizinan')

    <x-public.breadcrumb
        :items="[['label' => 'Layanan Publik', 'url' => route('public.layanan')]]"
        :current="$activeTabLabel"
    />

    <section class="lp-page-wrap">
        <div class="container">
            <div class="lp-intro">
                <div class="lp-kicker">
                    BERANDA &gt; LAYANAN PUBLIK &gt; <span id="layananKickerCurrent">{{ strtoupper($activeTabLabel) }}</span>
                </div>
                <h1 class="lp-main-title">Pelayanan Publik &amp; Pengawasan Ketenaganukliran</h1>
            </div>

            <div class="lp-tabbar-box" role="tablist" aria-label="Menu Layanan Publik">
                @foreach($layananData['tabs'] as $tabKey => $tabItem)
                    <button type="button"
                            class="ltab-btn lp-tab-btn {{ $tab === $tabKey ? 'active' : '' }}"
                            data-tab-label="{{ $tabItem['label'] }}"
                            onclick="switchLayananTab('{{ $tabKey }}', this)">
                        <span class="lp-tab-label">{{ $tabItem['label'] }}</span>
                        @if(!empty($tabItem['badge']))
                            <span class="lp-tab-badge">{{ $tabItem['badge'] }}</span>
                        @endif
                    </button>
                @endforeach
            </div>

            @include('public.layanan.pane-perizinan')
            @include('public.layanan.pane-inspeksi')
            @include('public.layanan.pane-penunjukan')
            @include('public.layanan.pane-pekerja-radiasi')
            @include('public.layanan.pane-petugas-ibn')
            @include('public.layanan.pane-sertifikasi')
        </div>
    </section>
@endsection
