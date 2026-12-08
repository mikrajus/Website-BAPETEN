@extends('layouts.public')

@section('title', __('portal.brand.site_title'))

@section('content')
    @include('pages.home.hero-slider')

    <section class="service-cards-section">
        <div class="container">
            <div class="service-cards-grid">
                @foreach($serviceCards as $srv)
                    <x-public.service-card :card="$srv" />
                @endforeach
            </div>
        </div>
    </section>

    @include('pages.home.strategic-info')

    <section class="shortcuts-section">
        <div class="container">
            <div class="shortcuts-split">
                <div class="shortcut-block">
                    <h3>{{ __('portal.home.shortcuts.quick_links') }}</h3>
                    <div class="shortcut-grid">
                        @foreach($shortcuts['quick_links'] as $link)
                            <x-public.shortcut-card :item="$link" />
                        @endforeach
                    </div>
                </div>

                <div class="shortcut-block">
                    <h3>{{ __('portal.home.shortcuts.international_links') }}</h3>
                    <div class="intl-grid">
                        @foreach($shortcuts['international_links'] as $link)
                            <x-public.shortcut-card :item="$link" />
                        @endforeach
                    </div>
                </div>

                <x-gpr-widget :gpr="$shortcuts['gpr'] ?? []" />
            </div>
        </div>
    </section>
@endsection
