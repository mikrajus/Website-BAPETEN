{{--
    Komponen Kartu Konten Menu Layanan Standar
    Digunakan oleh menu Penunjukan Sertifikasi, Pekerja Radiasi, Petugas IBN, dan Sertifikasi.
    Parameter: $paneData (array dengan keys: title, desc, cards)
--}}
<div class="lp-white-card mt-20">
    <h2 class="lp-card-title mb-10">{{ $paneData['title'] }}</h2>
    <p class="lp-card-desc">{{ $paneData['desc'] }}</p>
    @if(!empty($paneData['cards']))
        <div class="feature-cards-2col">
            @foreach($paneData['cards'] as $card)
                <x-public.feature-card :title="$card['title']" :desc="$card['desc']" />
            @endforeach
        </div>
    @endif
</div>

