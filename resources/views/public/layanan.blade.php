@extends('layouts.public')

@section('title', 'Layanan Publik — BAPETEN')

@section('content')
    <x-public.page-hero
        badge="LAYANAN PUBLIK"
        title="Pelayanan Publik & Pengawasan Ketenaganukliran"
        subtitle="Akses terpadu layanan perizinan daring (B@LIS 2.5), inspeksi keselamatan, penunjukan lembaga uji, serta sertifikasi kompetensi personel radiasi dan instalasi nuklir."
        section-class="layanan-hero"
        badge-class="layanan-badge"
    />

    <x-public.tab-bar
        :tabs="$layananData['tabs']"
        :active="$tab"
        bar-class="layanan-tabs-bar"
        nav-class="layanan-tabs-nav"
        btn-class="ltab-btn"
        js-handler="switchLayananTab"
    />

    <section class="layanan-body">
        <div class="container">
            <div class="l-pane {{ $tab === 'perizinan' ? 'active' : '' }}" id="lpane-perizinan">
                <div class="layanan-layout">
                    <div class="l-side-card">
                        <button type="button" class="l-side-btn {{ $sub !== 'ibn' ? 'active' : '' }}" onclick="switchPerizinanSub('frzr', this)">
                            <span>FRZR (Radiasi &amp; Medik)</span> <i class="fa fa-angle-right"></i>
                        </button>
                        <button type="button" class="l-side-btn {{ $sub === 'ibn' ? 'active' : '' }}" onclick="switchPerizinanSub('ibn', this)">
                            <span>IBN (Instalasi Nuklir)</span> <i class="fa fa-angle-right"></i>
                        </button>
                    </div>

                    <div class="l-main-card">
                        <div id="perizinan-sub-frzr" class="{{ $sub !== 'ibn' ? '' : 'is-hidden' }}">
                            <h2>Perizinan Fasilitas Radiasi dan Zat Radioaktif (FRZR)</h2>
                            <p>
                                Setiap orang atau badan yang akan memanfaatkan sumber radiasi pengion untuk keperluan <strong>Kesehatan</strong> (Radiodiagnostik, Intervensional, Radioterapi, Kedokteran Nuklir) maupun <strong>Industri dan Penelitian</strong> (Radiografi Industri, Gauging, Well Logging, Iradiator) wajib memiliki izin pemanfaatan dari BAPETEN melalui sistem B@LIS 2.5 yang terintegrasi dengan OSS Berbasis Risiko.
                            </p>

                            <div class="feature-cards-2col">
                                @foreach($layananData['frzr_cards'] as $fc)
                                    <x-public.feature-card :icon="$fc['icon']" :title="$fc['title']" :desc="$fc['desc']" />
                                @endforeach
                            </div>

                            <div class="prov-stats-box">
                                <div class="prov-stats-header">
                                    <h3><i class="fa fa-bar-chart"></i> DATA IZIN BERDASARKAN PROVINSI (AKTIF)</h3>
                                    <span class="prov-total-pill">Total Nasional: 18.420 Izin Aktif</span>
                                </div>
                                @foreach($provinceStats as $stat)
                                    <div class="prov-bar-row {{ $loop->last ? 'mb-0' : '' }}">
                                        <div class="prov-bar-label">
                                            <span>{{ $stat['province'] }}</span>
                                            <span>{{ $stat['label'] }}</span>
                                        </div>
                                        <div class="prov-bar-track">
                                            <div class="prov-bar-fill {{ $stat['width_class'] }}"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div id="perizinan-sub-ibn" class="{{ $sub === 'ibn' ? '' : 'is-hidden' }}">
                            <h2>Perizinan Instalasi dan Bahan Nuklir (IBN)</h2>
                            <p>
                                Pengawasan perizinan terhadap pembangunan dan pengoperasian Reaktor Nuklir (Reaktor Daya / PLTN dan Reaktor Nondaya / Riset) serta Instalasi Nuklir Nonreaktor (fasilitas fabrikasi bahan bakar nuklir, produksi radioisotop, dan penyimpanan bahan nuklir).
                            </p>
                            <div class="feature-cards-2col">
                                @foreach($layananData['ibn_cards'] as $ic)
                                    <x-public.feature-card :icon="$ic['icon']" :title="$ic['title']" :desc="$ic['desc']" />
                                @endforeach
                            </div>
                        </div>

                        <div class="balis-cta-banner">
                            <div>
                                <div class="balis-cta-title">Portal Perizinan Daring B@LIS 2.5</div>
                                <div class="balis-cta-sub">Ajukan permohonan izin baru, perpanjangan, atau pantau status evaluasi dokumen secara daring.</div>
                            </div>
                            <a href="https://balis.bapeten.go.id" target="_blank" rel="noopener" class="btn-balis">
                                Buka Portal B@LIS <i class="fa fa-external-link"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @foreach($layananData['extra_panes'] as $paneKey => $pane)
                <div class="l-pane {{ $tab === $paneKey ? 'active' : '' }}" id="lpane-{{ $paneKey }}">
                    <div class="l-main-card">
                        <h2>{{ $pane['title'] }}</h2>
                        <p>{{ $pane['desc'] }}</p>
                        @if(!empty($pane['cards']))
                            <div class="feature-cards-2col">
                                @foreach($pane['cards'] as $card)
                                    <x-public.feature-card :title="$card['title']" :desc="$card['desc']" />
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
