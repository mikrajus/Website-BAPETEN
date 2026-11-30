{{--
    Sub-menu Perizinan: Fasilitas Radiasi dan Zat Radioaktif (FRZR)
    Menampilkan:
    - Kolom Kiri: Kartu Sektor (Medik & Industri) dan Tahapan & Alur Proses Perizinan BALIS 2.5
    - Kolom Kanan: Kartu Akses BALIS 2.5 Online dan Dasar Hukum Perizinan
    Data sumber: LayananPerizinanInspeksiService::perizinanFrzr(), tahapanBalis(), dasarHukum()
--}}
<div id="perizinan-sub-frzr" class="lp-perizinan-view {{ $sub !== 'ibn' ? '' : 'is-hidden' }}">
    <div class="lp-content-grid">
        <div class="lp-left-col">
            <div class="lp-white-card">
                <div class="lp-card-head">
                    <div class="lp-card-icon lp-card-icon-image">
                        <img src="{{ asset('assets/img/perizinan.png') }}" alt="{{ $layananData['frzr']['title'] }}" class="lp-card-icon-img">
                    </div>
                    <div>
                        <h2 class="lp-card-title">{{ $layananData['frzr']['title'] }}</h2>
                        <div class="lp-card-unit">{{ $layananData['frzr']['unit'] }}</div>
                    </div>
                </div>

                <p class="lp-card-desc">{{ $layananData['frzr']['desc'] }}</p>

                <div class="lp-sector-grid">
                    @foreach($layananData['frzr']['sectors'] as $sector)
                        <div class="lp-sector-box">
                            <div class="lp-sector-title">
                                <i class="fa {{ $sector['icon'] }}"></i>
                                <span>{{ $sector['title'] }}</span>
                            </div>
                            <ul class="lp-sector-list">
                                @foreach($sector['items'] as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lp-white-card">
                <h2 class="lp-flow-heading">Tahapan &amp; Alur Proses Perizinan BALIS 2.5</h2>
                <div class="lp-steps-list">
                    @foreach($layananData['tahapan_balis'] as $step)
                        <div class="lp-step-row">
                            <div class="lp-step-num">{{ $step['num'] }}</div>
                            <div class="lp-step-body">
                                <div class="lp-step-title">{{ $step['title'] }}</div>
                                <div class="lp-step-desc">{{ $step['desc'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="lp-right-col">
            <div class="lp-balis-card">
                <div class="lp-balis-kicker">LAYANAN MANDIRI CEPAT</div>
                <h3 class="lp-balis-title">Sistem Perizinan BALIS Online</h3>
                <p class="lp-balis-desc">
                    Sistem BALIS melayani masyarakat mengajukan izin sumber radiasi dan zat radioaktif di seluruh Indonesia secara transparan.
                </p>
                <div class="lp-balis-action">
                    <a href="https://balis.bapeten.go.id" target="_blank" rel="noopener" class="lp-balis-btn">
                        <span>Akses Portal Balis 2.5</span>
                        <i class="fa fa-external-link"></i>
                    </a>
                </div>
            </div>

            <div class="lp-white-card lp-law-card">
                <h3 class="lp-law-heading">DASAR HUKUM</h3>
                <ul class="lp-law-list">
                    @foreach($layananData['dasar_hukum'] as $law)
                        <li>
                            <i class="fa fa-check-circle-o"></i>
                            <span>{{ $law }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</div>

