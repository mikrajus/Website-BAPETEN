{{--
    Sub-menu Inspeksi: Instalasi dan Bahan Nuklir (IBN)
    Menampilkan:
    - Kolom Kiri: Kartu Inspeksi IBN (DIIBN) dan tombol Akses Balis Smile
    - Kolom Kanan: Kartu Transparansi Hasil Inspeksi
    Data sumber: LayananPerizinanInspeksiService::inspeksi()
--}}
<div id="inspeksi-sub-ibn" class="lp-perizinan-view {{ $sub === 'ibn' ? '' : 'is-hidden' }}">
    <div class="lp-content-grid">
        <div class="lp-left-col">
            <div class="lp-inspeksi-inner-card">
                <div class="lp-card-head">
                    <div class="lp-card-icon lp-card-icon-image">
                        <img src="{{ asset('assets/img/inpeksi-logo.png') }}" alt="{{ $layananData['inspeksi']['ibn']['title'] }}" class="lp-card-icon-img">
                    </div>
                    <div>
                        <h2 class="lp-card-title">{{ $layananData['inspeksi']['ibn']['title'] }}</h2>
                        <div class="lp-card-unit">{{ $layananData['inspeksi']['ibn']['unit'] }}</div>
                    </div>
                </div>

                <p class="lp-card-desc">{{ $layananData['inspeksi']['ibn']['desc'] }}</p>
            </div>

            <div class="lp-ibn-action-wrap">
                <a href="{{ $layananData['inspeksi']['ibn']['btn']['url'] }}" target="_blank" rel="noopener" class="lp-ibn-balis-btn">
                    <span>{{ $layananData['inspeksi']['ibn']['btn']['label'] }}</span>
                    <i class="fa fa-external-link"></i>
                </a>
            </div>
        </div>

        @include('public.layanan._card-transparansi-inspeksi')
    </div>
</div>

