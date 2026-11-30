@extends('layouts.public')

@section('title', 'Kontak Kami — BAPETEN')

@section('content')
    <x-public.page-hero
        :title="$kontakData['title'] ?? 'Kontak Kami'"
        subtitle="Hubungi kantor pusat, loket pelayanan perizinan, atau layanan kehumasan Badan Pengawas Tenaga Nuklir."
        section-class="kontak-hero"
    />

    <section class="kontak-body">
        <div class="container">
            <div class="map-frame-box">
                <iframe
                    title="Lokasi Kantor Pusat BAPETEN"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=106.814%2C-6.168%2C106.826%2C-6.158&amp;layer=mapnik"
                    class="kontak-map-iframe">
                </iframe>
            </div>

            @if(!empty($kontakData['cards']))
                <div class="kontak-grid">
                    @foreach($kontakData['cards'] as $card)
                        <div class="k-card">
                            <h3><i class="fa {{ $card['icon'] }}"></i> {{ $card['title'] }}</h3>
                            @foreach($card['items'] as $item)
                                <div class="k-item">
                                    @if(!empty($item['label']))
                                        <strong>{{ $item['label'] }}</strong>
                                    @endif
                                    @if(!empty($item['highlight']))
                                        <span class="k-hotline-val">{{ $item['value'] }}</span>
                                    @else
                                        {{ $item['value'] }}
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @elseif(!empty($kontakData['content_html']))
                <div class="terms-card">
                    {!! $kontakData['content_html'] !!}
                </div>
            @endif
        </div>
    </section>
@endsection
