{{--
    Menu Tab Profil: Program Prioritas
    Menampilkan Arah Kebijakan BAPETEN (RPJMN 2025-2029 & RKP) serta
    Kontribusi pada Agenda Prioritas Nasional (Prioritas Nasional 2 & 4).
    Data sumber: ProfileContentService::programPrioritas()
--}}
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

