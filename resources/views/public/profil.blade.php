{{-- Halaman Profil Institusi (/profil) --}}
@extends('layouts.public')

@section('title', __('portal.profil.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/portal-profil.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/portal-profil-sections.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/portal-organisasi.css') }}">
@endpush

@section('content')
    @php
        $profilTabs = ! empty($pillItems) ? $pillItems : $profilData['tabs'];
        $activeProfilLabel = collect($profilTabs)->firstWhere('key', $tab)['label']
            ?? ($profilData['tabs'][$tab]['label'] ?? __('portal.nav.profile'));
    @endphp

    <x-public.breadcrumb
        :items="[['label' => __('portal.nav.profile'), 'url' => route('public.profil')]]"
        :current="$activeProfilLabel"
    />

    <section class="profil-intro">
        <div class="container">
            <h1>{{ __('portal.profil.hero_title') }}</h1>
            <p>{{ __('portal.profil.hero_subtitle') }}</p>
        </div>
    </section>

    <x-public.tab-bar
        :tabs="$profilTabs"
        :active="$tab"
        bar-class="profil-tabs-bar"
        nav-class="profil-tabs-nav"
        btn-class="ptab-btn"
        js-handler="switchProfilTab"
    />

    <section class="profil-body">
        <div class="container">
            @include('public.profil.pane-tentang')
            @include('public.profil.pane-struktur')
            @include('public.profil.pane-ruang-lingkup')
            @include('public.profil.pane-arti-logo')
            @include('public.profil.pane-program-prioritas')
        </div>
    </section>

    @include('public.profil.modal-pimpinan')
@endsection
