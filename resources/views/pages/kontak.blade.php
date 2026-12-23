@extends('layouts.public')

@section('title', __('portal.kontak.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-profil.css') }}">
@endpush

@section('content')
    <x-public.breadcrumb :current="$kontakData['breadcrumb'] ?? __('portal.kontak.title')" />

    <div class="kontak-banner-hero">
        @if(!empty($kontakData['banner_url']))
            <img src="{{ $kontakData['banner_url'] }}"
                 alt="{{ __('portal.kontak.banner_alt') }}"
                 class="kontak-banner-img">
        @endif
    </div>

    <section class="kontak-page-wrap">
        <div class="container">
            <div class="kontak-main-panel">
                @if(!empty($kontakData['title']))
                    <h1 class="kontak-heading">{{ $kontakData['title'] }}</h1>
                @endif

                @if(empty($kontakData['is_blank']))
                    <div class="kontak-top-row {{ empty($kontakData['office']) ? 'is-map-only' : '' }}">
                        <div class="kontak-map-col">
                            <iframe
                                title="{{ __('portal.kontak.map_title') }}"
                                src="{{ $kontakData['map_embed_url'] }}"
                                class="kontak-map-iframe"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>

                        @if(!empty($kontakData['office']))
                            @php($office = $kontakData['office'])
                            <div class="kontak-office-col">
                                <h2 class="kontak-office-title">{{ $office['title'] }}</h2>

                                @if(!empty($office['address_lines']))
                                    <div class="kontak-office-addr">
                                        @foreach($office['address_lines'] as $line)
                                            <div>{{ $line }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                @if(!empty($office['channels']))
                                    <div class="kontak-office-channels">
                                        @foreach($office['channels'] as $ch)
                                            @if(!empty($ch['href']))
                                                <a href="{{ $ch['href'] }}"
                                                   class="kontak-channel"
                                                   @if(str_starts_with($ch['href'], 'http')) target="_blank" rel="noopener" @endif>
                                                    <span class="kontak-channel-badge {{ $ch['badge_class'] }}" aria-hidden="true">
                                                        <i class="fa {{ $ch['icon'] }}"></i>
                                                    </span>
                                                    <span class="kontak-channel-text">{{ $ch['value'] }}</span>
                                                </a>
                                            @else
                                                <div class="kontak-channel">
                                                    <span class="kontak-channel-badge {{ $ch['badge_class'] }}" aria-hidden="true">
                                                        <i class="fa {{ $ch['icon'] }}"></i>
                                                    </span>
                                                    <span class="kontak-channel-text">{{ $ch['value'] }}</span>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    @if(!empty($kontakData['sections']))
                        <div class="kontak-units-stack">
                            @foreach($kontakData['sections'] as $sec)
                                <div class="kontak-unit-row">
                                    <h2 class="kontak-unit-name">{{ $sec['title'] }}</h2>
                                    <div class="kontak-channels-list">
                                        @foreach($sec['channels'] as $ch)
                                            @if(!empty($ch['href']))
                                                <a href="{{ $ch['href'] }}"
                                                   class="kontak-channel"
                                                   @if(str_starts_with($ch['href'], 'http')) target="_blank" rel="noopener" @endif>
                                                    <span class="kontak-channel-badge {{ $ch['badge_class'] }}" aria-hidden="true">
                                                        <i class="fa {{ $ch['icon'] }}"></i>
                                                    </span>
                                                    <span class="kontak-channel-text">{{ $ch['value'] }}</span>
                                                </a>
                                            @else
                                                <div class="kontak-channel">
                                                    <span class="kontak-channel-badge {{ $ch['badge_class'] }}" aria-hidden="true">
                                                        <i class="fa {{ $ch['icon'] }}"></i>
                                                    </span>
                                                    <span class="kontak-channel-text">{{ $ch['value'] }}</span>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif(!empty($kontakData['content_html']))
                        <div class="kontak-raw-content">
                            {!! $kontakData['content_html'] !!}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </section>
@endsection
