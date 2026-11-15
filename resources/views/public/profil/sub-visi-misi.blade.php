<div class="sub-pane {{ $sub === 'visi-misi' ? 'active' : '' }}" id="sub-visi-misi">
    <div class="vm-navy-card">
        <span class="vm-gold-pill">{{ $profilData['visi_misi']['visi']['badge'] }}</span>
        <h2 class="vm-visi-quote">{{ $profilData['visi_misi']['visi']['statement'] }}</h2>
        <p class="vm-visi-desc">{{ $profilData['visi_misi']['visi']['description'] }}</p>
        <div class="vm-visi-divider"></div>
        <div class="vm-visi-source">{{ $profilData['visi_misi']['visi']['source'] }}</div>
    </div>

    <div class="vm-navy-card">
        <span class="vm-gold-pill">{{ $profilData['visi_misi']['strategis_badge'] }}</span>

        <div class="vm-block">
            <h3 class="vm-block-title">MISI</h3>
            <p class="vm-block-intro">{{ $profilData['visi_misi']['misi_intro'] }}</p>
            <ol class="vm-ordered-list">
                @foreach($profilData['visi_misi']['misi_items'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>
        </div>

        <div class="vm-block">
            <h3 class="vm-block-title">TUJUAN STRATEGIS</h3>
            <p class="vm-block-intro">{{ $profilData['visi_misi']['tujuan_intro'] }}</p>
            <ol class="vm-ordered-list">
                @foreach($profilData['visi_misi']['tujuan_items'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>
        </div>

        <div class="vm-block mb-0">
            <h3 class="vm-block-title">SASARAN STRATEGIS</h3>
            <p class="vm-block-intro">{{ $profilData['visi_misi']['sasaran_intro'] }}</p>
            @foreach($profilData['visi_misi']['sasaran_groups'] as $group)
                <div class="vm-sasaran-group">
                    <div class="vm-sasaran-title">{{ $group['title'] }}</div>
                    <div class="vm-indikator-label">Indikator kinerja:</div>
                    <ul class="vm-bullet-list">
                        @foreach($group['indicators'] as $indicator)
                            <li>{{ $indicator }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</div>

