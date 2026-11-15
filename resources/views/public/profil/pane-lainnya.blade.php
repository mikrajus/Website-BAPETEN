<div class="tab-pane {{ $tab === 'ruang-lingkup' ? 'active' : '' }}" id="pane-ruang-lingkup">
    <div class="content-card rl-card">
        @foreach($profilData['ruang_lingkup'] as $section)
            <section class="rl-section">
                <h2 class="rl-heading">{{ $section['heading'] }}</h2>
                <p class="rl-intro">{{ $section['intro'] }}</p>

                @foreach($section['items'] as $item)
                    <div class="rl-item">
                        <h3 class="rl-subheading">{{ $item['title'] }}</h3>
                        @foreach($item['paragraphs'] as $paragraph)
                            <p class="rl-paragraph">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endforeach
            </section>
        @endforeach
    </div>
</div>

<div class="tab-pane {{ $tab === 'arti-logo' ? 'active' : '' }}" id="pane-arti-logo">
    <div class="content-card logo-outer-card">
        <div class="logo-meaning-layout">
            <div class="logo-showcase-card">
                <img src="{{ asset('assets/img/logo_bapeten.jpg') }}" alt="Lambang BAPETEN" class="logo-showcase-img">
                <div class="logo-showcase-caption">BADAN PENGAWAS<br>TENAGA NUKLIR</div>
            </div>

            <div class="logo-meaning-stack">
                @foreach($profilData['arti_logo'] as $logo)
                    <div class="logo-meaning-card">
                        <h3 class="logo-meaning-title">{{ $logo['title'] }}</h3>
                        <p class="logo-meaning-desc">{{ $logo['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="tab-pane {{ $tab === 'program-prioritas' ? 'active' : '' }}" id="pane-program-prioritas">
    <div class="content-card pp-outer-card">
        @php($pp = $profilData['program_prioritas'])
        <h2 class="pp-main-title">{{ $pp['title'] }}</h2>
        <p class="pp-subtitle">{{ $pp['subtitle'] }}</p>

        <div class="pp-section-label">I. ARAH KEBIJAKAN BAPETEN</div>
        <div class="pp-policy-grid">
            @foreach($pp['arah_kebijakan'] as $policy)
                <div class="pp-policy-card {{ $policy['full'] ? 'pp-card-full' : '' }}">
                    <h3 class="pp-policy-title">{{ $policy['title'] }}</h3>
                    <p class="pp-policy-desc">{{ $policy['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="pp-section-label pp-section-label-spaced">II. KONTRIBUSI PADA AGENDA PRIORITAS NASIONAL</div>
        <div class="pp-national-grid">
            @foreach($pp['prioritas_nasional'] as $pn)
                <div class="pp-national-card">
                    <h3 class="pp-national-title">{{ $pn['title'] }}</h3>
                    <p class="pp-national-intro">{{ $pn['intro'] }}</p>

                    @foreach($pn['items'] as $focus)
                        <div class="pp-focus-item">
                            <div class="pp-focus-title">{{ $focus['title'] }}</div>
                            <p class="pp-focus-desc">{{ $focus['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <div class="pp-source-note">Sumber:</div>
    </div>
</div>

