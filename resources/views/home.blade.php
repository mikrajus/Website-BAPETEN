@extends('layouts.public')

@section('title', __('portal.brand.site_title'))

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

                <div class="shortcut-block">
                    <h3>{{ __('portal.home.shortcuts.gpr_articles') }}</h3>
                    @if(($shortcuts['gpr']['mode'] ?? '') === 'widget')
                        <div class="gpr-widget-wrap">
                            {!! $shortcuts['gpr']['widget_html'] !!}
                        </div>
                        @if(!empty($shortcuts['gpr']['script_url']))
                            <script type="text/javascript" src="{{ $shortcuts['gpr']['script_url'] }}" async></script>
                        @endif
                    @elseif(!empty($shortcuts['gpr']['items']))
                        <div class="gpr-card gpr-home-card">
                            <div class="gpr-list">
                                @foreach($shortcuts['gpr']['items'] as $gprItem)
                                    <a href="{{ $gprItem['url'] }}"
                                       @if(!empty($gprItem['external'])) target="_blank" rel="noopener" @endif
                                       class="gpr-item">
                                        <div>
                                            <div class="gpr-item-date">{{ $gprItem['meta'] }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
