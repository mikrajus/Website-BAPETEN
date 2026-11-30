{{--
    Menu Tab Profil: Struktur Organisasi
    Menampilkan fitur pencarian unit kerja, mode Bagan Visual (gambar bagan dinamis +
    kartu Pimpinan Tinggi BAPETEN), dan mode Daftar Unit Kerja (grid 3 kolom).
--}}
<div class="tab-pane {{ $tab === 'struktur' ? 'active' : '' }}" id="pane-struktur">
    <div class="org-filter-bar">
        <div class="org-search-field">
            <i class="fa fa-search"></i>
            <input type="text" id="orgUnitSearch" placeholder="Cari Unit Kerja" oninput="searchOrgUnits()" aria-label="Cari Unit Kerja">
        </div>

        <div class="org-mode-switch" role="tablist" aria-label="Tampilan Struktur Organisasi">
            <button type="button" id="btnOrgVisual" class="org-switch-btn active" onclick="setOrgDisplayMode('visual', this)">Bagan Visual</button>
            <button type="button" id="btnOrgList" class="org-switch-btn" onclick="setOrgDisplayMode('list', this)">Daftar Unit Kerja</button>
        </div>
    </div>

    <div id="orgViewVisual">
        @if(!empty($orgChartImageUrl))
            <div class="org-chart-wrap">
                <img src="{{ $orgChartImageUrl }}"
                     alt="Struktur Organisasi BAPETEN"
                     class="org-chart-img">
            </div>
        @endif

        @if($pimpinanList->isNotEmpty())
            <div class="pimpinan-section">
                <h2 class="pimpinan-heading">Pimpinan Tinggi BAPETEN</h2>
                <div class="pimpinan-scroll-row">
                    @foreach($pimpinanList as $pimpinan)
                        <article class="pimpinan-card {{ $pimpinan->isKepalaBapeten() ? 'is-featured' : '' }}"
                                 role="button"
                                 tabindex="0"
                                 data-unit="{{ $pimpinan->unitKerja($isEn ?? false) }}"
                                 data-nama="{{ $pimpinan->nama }}"
                                 data-foto="{{ $pimpinan->foto_url }}"
                                 onclick="openPimpinanModal(this)"
                                 onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openPimpinanModal(this);}">
                            <div class="pimpinan-photo-box">
                                <img src="{{ $pimpinan->foto_url }}" alt="{{ $pimpinan->nama }}">
                            </div>
                            <span class="pimpinan-unit-badge">{{ $pimpinan->unitKerja($isEn ?? false) }}</span>
                            <div class="pimpinan-name">{{ $pimpinan->nama }}</div>
                            @if($pimpinan->deskripsi)
                                <p class="pimpinan-desc">{{ $pimpinan->deskripsi }}</p>
                            @endif
                            @include('public.profil._pimpinan-konten-source', ['pejabat' => $pimpinan, 'unit' => null])
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div id="orgViewList" class="org-unit-table is-hidden">
        @foreach($unitKerjaList as $unit)
            @php($pejabat = $unit->resolvePejabat($pimpinanList))
            <article class="org-unit-card org-unit-searchable"
                     data-unit="{{ ($isEn ?? false) && $unit->nama_en ? $unit->nama_en : $unit->nama_id }}"
                     data-nama="{{ $pejabat?->nama ?? 'Belum ada pejabat tercatat' }}"
                     data-foto="{{ $pejabat?->foto_url ?? asset('assets/img/default-pimpinan.svg') }}">
                <div class="org-unit-card-head">
                    <div class="org-unit-title-id">{{ $unit->nama_id }}</div>
                    @if($unit->nama_en)
                        <div class="org-unit-title-en">{{ $unit->nama_en }}</div>
                    @endif
                </div>
                <div class="org-unit-divider"></div>
                <div class="org-unit-official-block">
                    <div class="org-unit-official-label">Pejabat saat ini:</div>
                    <div class="org-unit-official-name">{{ $pejabat?->nama }}</div>
                </div>
                <button type="button"
                        class="org-unit-profile-btn"
                        onclick="openPimpinanModal(this.closest('.org-unit-card'))">
                    Lihat profil <span aria-hidden="true">&rsaquo;</span>
                </button>
                @include('public.profil._pimpinan-konten-source', ['pejabat' => $pejabat, 'unit' => $unit])
            </article>
        @endforeach
        <div id="orgEmptyState" class="org-empty-state is-hidden">Unit kerja tidak ditemukan.</div>
    </div>
</div>
