@extends('layouts.public')

@section('title', 'Profil Institusi — BAPETEN')

@section('content')
    <x-public.page-hero
        badge="PROFIL INSTITUSI"
        title="Profil Resmi Badan Pengawas Tenaga Nuklir (BAPETEN)"
        subtitle="Lembaga Pemerintah Nonkementerian yang bertugas melaksanakan pengawasan pemanfaatan tenaga nuklir di Indonesia demi keselamatan, keamanan, dan ketenteraman masyarakat."
    />

    <x-public.tab-bar
        :tabs="$profilData['tabs']"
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
            @include('public.profil.pane-lainnya')
        </div>
    </section>

    @include('public.profil.modal-pejabat')
@endsection
