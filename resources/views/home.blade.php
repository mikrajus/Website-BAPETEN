@extends('layouts.public')

@section('title', ($isEn ?? false) ? 'BAPETEN — Nuclear Energy Regulatory Agency' : 'BAPETEN — Badan Pengawas Tenaga Nuklir')

@section('content')
    @include('public.home.hero-slider')

    <section class="service-cards-section">
        <div class="container">
            <div class="service-cards-grid">
                @foreach($serviceCards as $srv)
                    <x-public.service-card :card="$srv" />
                @endforeach
            </div>
        </div>
    </section>

    @include('public.home.strategic-info')

    <section class="shortcuts-section">
        <div class="container">
            <div class="shortcuts-split">
                <div class="shortcut-block">
                    <h3>{{ ($isEn ?? false) ? 'Quick Links' : 'Tautan Pintas' }}</h3>
                    <div class="shortcut-grid">
                        @foreach($shortcuts['quick_links'] as $link)
                            <x-public.shortcut-card :item="$link" />
                        @endforeach
                    </div>
                </div>

                <div class="shortcut-block">
                    <h3>{{ ($isEn ?? false) ? 'International Links' : 'Tautan Internasional' }}</h3>
                    <div class="intl-grid">
                        @foreach($shortcuts['international_links'] as $link)
                            <x-public.shortcut-card :item="$link" />
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
