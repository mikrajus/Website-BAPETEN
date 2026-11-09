@extends('layouts.public')

@section('title', 'I-CoNSEP — BAPETEN')

@section('content')
    <x-public.page-hero
        badge="NUCLEAR SECURITY & EMERGENCY PREPAREDNESS"
        title="I-CoNSEP (Indonesia Center on Nuclear Security and Emergency Preparedness)"
        subtitle="Pusat Koordinasi Nasional Keamanan Nuklir dan Kesiapsiagaan Tanggap Darurat Ketenaganukliran Republik Indonesia."
        section-class="iconsep-hero"
        badge-class="iconsep-badge"
    />

    <x-public.tab-bar
        :tabs="$iconsepData['tabs']"
        :active="$tab"
        bar-class="ic-tabs-bar"
        nav-class="ic-tabs-nav"
        btn-class="ic-tab-btn"
        js-handler="switchIcTab"
    />

    <section class="ic-body">
        <div class="container">
            <div class="ic-card">
                @foreach($iconsepData['panes'] as $paneKey => $pane)
                    <div class="ic-pane {{ $tab === $paneKey ? 'active' : '' }}" id="ic-{{ $paneKey }}">
                        <h2>{{ $pane['title'] }}</h2>
                        @foreach($pane['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <x-public.related-posts :posts="$beritaLainnya" :show-all-link="false" />
        </div>
    </section>
@endsection
