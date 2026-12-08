{{--
    Sub-menu Perizinan: Instalasi dan Bahan Nuklir (IBN)
    Menampilkan:
    - Kartu Pengantar Selamat Datang (Balis L-NINO)
    - Kolom Kiri: Kartu 5 Tahapan Perizinan PLTN & Tombol Akses Balis L-NINO
    - Kolom Kanan: Kartu Konsultasi Teknis Pra-Lisensi PLTN (Email DPIBN)
    Data sumber: LayananPerizinanInspeksiService::perizinanIbn()
--}}
<div id="perizinan-sub-ibn" class="lp-perizinan-view {{ $sub === 'ibn' ? '' : 'is-hidden' }}">
    <div class="lp-white-card lp-ibn-welcome-card">
        <h2 class="lp-welcome-title">{{ $layananData['ibn']['welcome']['title'] }}</h2>
        @foreach($layananData['ibn']['welcome']['paragraphs'] as $p)
            <p class="lp-welcome-desc">{{ $p }}</p>
        @endforeach
    </div>

    <div class="lp-content-grid lp-ibn-bottom-grid">
        <div class="lp-left-col">
            <div class="lp-white-card">
                <div class="lp-card-head">
                    <div class="lp-card-icon">
                        <i class="fa fa-file-text-o"></i>
                    </div>
                    <div>
                        <h2 class="lp-card-title">{{ $layananData['ibn']['card']['title'] }}</h2>
                        <div class="lp-card-unit">{{ $layananData['ibn']['card']['unit'] }}</div>
                    </div>
                </div>

                <p class="lp-card-desc">{{ $layananData['ibn']['card']['desc'] }}</p>

                <div class="lp-ibn-stages-kicker">{{ $layananData['ibn']['card']['stages_title'] }}</div>
                <div class="lp-ibn-stages-grid">
                    @foreach($layananData['ibn']['card']['stages'] as $stg)
                        <div class="lp-ibn-stage-item">
                            <div class="lp-ibn-stage-num">{{ $stg['num'] }}</div>
                            <div class="lp-ibn-stage-label">{{ $stg['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lp-ibn-action-wrap">
                <a href="https://balis.bapeten.go.id" target="_blank" rel="noopener" class="lp-ibn-balis-btn">
                    <span>{{ __('portal.layanan.lnino_btn') }}</span>
                    <i class="fa fa-external-link"></i>
                </a>
            </div>
        </div>

        <aside class="lp-right-col">
            <div class="lp-balis-card lp-ibn-consult-card">
                <h3 class="lp-ibn-consult-title">{{ $layananData['ibn']['konsultasi']['title'] }}</h3>
                <p class="lp-ibn-consult-desc">{{ $layananData['ibn']['konsultasi']['desc'] }}</p>
                <div class="lp-ibn-consult-action">
                    <a href="mailto:{{ $layananData['ibn']['konsultasi']['email'] }}" class="lp-ibn-email-btn">
                        Email: {{ $layananData['ibn']['konsultasi']['email'] }}
                    </a>
                </div>
            </div>
        </aside>
    </div>
</div>

