@extends('layouts.public')

@section('title', 'Layanan Publik — BAPETEN')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/portal-profil.css') }}">
@endpush

@section('content')
    @php($activeTabLabel = $layananData['tabs'][$tab]['label'] ?? 'Perizinan')

    <x-public.breadcrumb
        :items="[['label' => 'Layanan Publik', 'url' => route('public.layanan')]]"
        :current="$activeTabLabel"
    />

    <section class="lp-page-wrap">
        <div class="container">
            <div class="lp-intro">
                <div class="lp-kicker">
                    BERANDA &gt; LAYANAN PUBLIK &gt; <span id="layananKickerCurrent">{{ strtoupper($activeTabLabel) }}</span>
                </div>
                <h1 class="lp-main-title">Pelayanan Publik &amp; Pengawasan Ketenaganukliran</h1>
            </div>

            <div class="lp-tabbar-box" role="tablist" aria-label="Menu Layanan Publik">
                @foreach($layananData['tabs'] as $tabKey => $tabItem)
                    <button type="button"
                            class="ltab-btn lp-tab-btn {{ $tab === $tabKey ? 'active' : '' }}"
                            data-tab-label="{{ $tabItem['label'] }}"
                            onclick="switchLayananTab('{{ $tabKey }}', this)">
                        <span class="lp-tab-label">{{ $tabItem['label'] }}</span>
                        @if(!empty($tabItem['badge']))
                            <span class="lp-tab-badge">{{ $tabItem['badge'] }}</span>
                        @endif
                    </button>
                @endforeach
            </div>

            <div class="l-pane {{ $tab === 'perizinan' ? 'active' : '' }}" id="lpane-perizinan">
                <div class="lp-sub-pills">
                    <button type="button"
                            class="lp-sub-pill {{ $sub !== 'ibn' ? 'active' : '' }}"
                            onclick="switchPerizinanSub('frzr', this)">
                        Fasilitas Radiasi dan Zat Radioaktif (FRZR)
                    </button>
                    <button type="button"
                            class="lp-sub-pill {{ $sub === 'ibn' ? 'active' : '' }}"
                            onclick="switchPerizinanSub('ibn', this)">
                        Instalasi dan Bahan Nuklir (IBN)
                    </button>
                </div>

                {{-- Sub-tab FRZR --}}
                <div id="perizinan-sub-frzr" class="lp-perizinan-view {{ $sub !== 'ibn' ? '' : 'is-hidden' }}">
                    <div class="lp-content-grid">
                        <div class="lp-left-col">
                            <div class="lp-white-card">
                                <div class="lp-card-head">
                                    <div class="lp-card-icon">
                                        <i class="fa fa-file-text-o"></i>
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

                {{-- Sub-tab IBN --}}
                <div id="perizinan-sub-ibn" class="lp-perizinan-view {{ $sub === 'ibn' ? '' : 'is-hidden' }}">
                    {{-- Welcome Card --}}
                    <div class="lp-white-card lp-ibn-welcome-card">
                        <h2 class="lp-welcome-title">{{ $layananData['ibn']['welcome']['title'] }}</h2>
                        @foreach($layananData['ibn']['welcome']['paragraphs'] as $p)
                            <p class="lp-welcome-desc">{{ $p }}</p>
                        @endforeach
                    </div>

                    {{-- 2-column Bottom Section --}}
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
                                    <span>Akses Balis L-NINO</span>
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
            </div>

            @foreach($layananData['extra_panes'] as $paneKey => $pane)
                <div class="l-pane {{ $tab === $paneKey ? 'active' : '' }}" id="lpane-{{ $paneKey }}">
                    <div class="lp-white-card mt-20">
                        <h2 class="lp-card-title mb-10">{{ $pane['title'] }}</h2>
                        <p class="lp-card-desc">{{ $pane['desc'] }}</p>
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
