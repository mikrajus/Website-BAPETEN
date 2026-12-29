{{--
    Menu Tab Profil: Struktur Organisasi
    Menampilkan fitur pencarian unit kerja, mode Bagan Visual (gambar bagan dinamis +
    kartu Pimpinan Tinggi BAPETEN), dan mode Daftar Unit Kerja (grid 3 kolom).
--}}
<div class="tab-pane {{ $tab === 'struktur' ? 'active' : '' }}" id="pane-struktur">
    <div class="org-filter-bar">
        <div class="org-search-field">
            <i class="fa fa-search"></i>
            <input type="text" id="orgUnitSearch" placeholder="{{ __('portal.profil.org_search_placeholder') }}" oninput="searchOrgUnits()" aria-label="{{ __('portal.profil.org_search_placeholder') }}">
        </div>

        <div class="org-mode-switch" role="tablist" aria-label="{{ __('portal.profil.org_mode_label') }}">
            <button type="button" id="btnOrgVisual" class="org-switch-btn active" onclick="setOrgDisplayMode('visual', this)">{{ __('portal.profil.org_visual') }}</button>
            <button type="button" id="btnOrgList" class="org-switch-btn" onclick="setOrgDisplayMode('list', this)">{{ __('portal.profil.org_list') }}</button>
        </div>
    </div>

    <div id="orgViewVisual">
        @php($strukturHtml = trim((string) ($profilData['struktur']['content_html'] ?? '')))
        @if($strukturHtml !== '')
            <div class="org-chart-wrap profil-db-content">
                {!! \App\Support\Html::clean($strukturHtml) !!}
            </div>
        @endif

        @if($pimpinanList->isNotEmpty())
            <div class="pimpinan-section">
                <h2 class="pimpinan-heading">{{ __('portal.profil.pimpinan_heading') }}</h2>
                <div class="pimpinan-scroll-row">
                    @foreach($pimpinanList as $pimpinan)
                        <article class="pimpinan-card {{ $pimpinan->isKepalaBapeten() ? 'is-featured' : '' }}"
                                 role="button"
                                 tabindex="0"
                                 data-unit="{{ $pimpinan->nama_unit }}"
                                 data-nama="{{ $pimpinan->nama_pimpinan }}"
                                 data-foto="{{ $pimpinan->foto_url ?? '' }}"
                                 onclick="openPimpinanModal(this)"
                                 onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openPimpinanModal(this);}">
                            <div class="pimpinan-photo-box">
                                @if($pimpinan->foto_url)
                                    <img src="{{ $pimpinan->foto_url }}" alt="{{ $pimpinan->nama_pimpinan }}">
                                @endif
                            </div>
                            <span class="pimpinan-unit-badge">{{ $pimpinan->nama_unit }}</span>
                            <div class="pimpinan-name">{{ $pimpinan->nama_pimpinan }}</div>
                            @if($pimpinan->tugas)
                                <p class="pimpinan-desc">{{ $pimpinan->tugas }}</p>
                            @endif
                            @include('pages.profil._pimpinan-konten-source', ['pejabat' => $pimpinan, 'unit' => null])
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div id="orgViewList" class="org-unit-table is-hidden">
        @foreach($unitKerjaList as $unit)
            @php($pejabat = $unit->resolvePejabat($pimpinanList))
            @php($unitTitle = trim((string) ($unit->nama_unit ?? '')))
            <article class="org-unit-card org-unit-searchable"
                     data-unit="{{ $unitTitle }}"
                     data-nama="{{ $pejabat?->nama_pimpinan ?? __('portal.profil.no_official') }}"
                     data-foto="{{ $pejabat?->foto_url ?? '' }}">
                <div class="org-unit-card-head">
                    <div class="org-unit-title-id">{{ $unitTitle }}</div>
                </div>
                <div class="org-unit-divider"></div>
                <div class="org-unit-official-block">
                    <div class="org-unit-official-label">{{ __('portal.profil.current_official') }}</div>
                    <div class="org-unit-official-name">{{ $pejabat?->nama_pimpinan }}</div>
                </div>
                <button type="button"
                        class="org-unit-profile-btn"
                        onclick="openPimpinanModal(this.closest('.org-unit-card'))">
                    {{ __('portal.profil.view_profile') }} <span aria-hidden="true">&rsaquo;</span>
                </button>
                @include('pages.profil._pimpinan-konten-source', ['pejabat' => $pejabat, 'unit' => $unit])
            </article>
        @endforeach
        <div id="orgEmptyState" class="org-empty-state is-hidden">{{ __('portal.profil.org_empty') }}</div>
    </div>
</div>
