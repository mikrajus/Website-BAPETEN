{{--
    Sub-menu Inspeksi: Fasilitas Radiasi dan Zat Radioaktif (FRZR)
    Menampilkan:
    - Kolom Kiri: Kartu Inspeksi FRZR (DIFRZR) beserta 2 kotak jenis inspeksi (Rutin/Berkala & Khusus)
    - Kolom Kanan: Kartu Transparansi Hasil Inspeksi
    Data sumber: LayananPerizinanInspeksiService::inspeksi()
--}}
<div id="inspeksi-sub-frzr" class="lp-perizinan-view {{ $sub !== 'ibn' ? '' : 'is-hidden' }}">
    <div class="lp-content-grid">
        <div class="lp-left-col">
            <div class="lp-inspeksi-inner-card">
                <div class="lp-card-head">
                    <div class="lp-card-icon lp-card-icon-image">
                        <img src="{{ asset('assets/img/inpeksi-logo.png') }}" alt="{{ $layananData['inspeksi']['frzr']['title'] }}" class="lp-card-icon-img">
                    </div>
                    <div>
                        <h2 class="lp-card-title">{{ $layananData['inspeksi']['frzr']['title'] }}</h2>
                        <div class="lp-card-unit">{{ $layananData['inspeksi']['frzr']['unit'] }}</div>
                    </div>
                </div>

                <p class="lp-card-desc">{{ $layananData['inspeksi']['frzr']['desc'] }}</p>

                <div class="lp-sector-grid">
                    @foreach($layananData['inspeksi']['frzr']['sectors'] as $sector)
                        <div class="lp-sector-box">
                            <div class="lp-sector-title">
                                <span>{{ $sector['title'] }}</span>
                            </div>
                            <p class="lp-sector-desc">{{ $sector['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @include('public.layanan._card-transparansi-inspeksi')
    </div>
</div>

