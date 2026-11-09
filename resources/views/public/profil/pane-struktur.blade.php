<div class="tab-pane {{ $tab === 'struktur' ? 'active' : '' }}" id="pane-struktur">
    <div class="org-toolbar">
        <div>
            <h2 class="org-main-heading">Struktur Organisasi BAPETEN</h2>
            <p class="org-sub-caption">Klik pada unit kerja atau nama pejabat untuk melihat profil lengkap pejabat.</p>
        </div>
        <div class="org-mode-btns">
            <button type="button" class="org-mode-btn active" onclick="toggleOrgView('visual', this)">Bagan Visual</button>
            <button type="button" class="org-mode-btn" onclick="toggleOrgView('list', this)">Daftar Unit Kerja</button>
        </div>
    </div>

    <div id="org-view-visual" class="org-tree-box">
        <div class="org-node-head" onclick="openPejabatModal('Plt. Kepala BAPETEN', 'Sugeng Sumbarjo, M.Eng.', 'Pembina Utama Madya (IV/d)', 'Memimpin pelaksanaan tugas dan fungsi pengawasan tenaga nuklir nasional secara keseluruhan.')">
            <div class="org-avatar"><i class="fa fa-user"></i></div>
            <div>
                <div class="org-head-kicker">PIMPINAN TERTINGGI</div>
                <div class="org-head-role">KEPALA BAPETEN</div>
                <div class="org-head-sub">Sugeng Sumbarjo, M.Eng. • Klik untuk detail profil</div>
            </div>
        </div>

        <div class="org-branches-grid">
            @foreach($profilData['org_branches'] as $branch)
                <div class="org-branch-col">
                    <div class="org-branch-title"><i class="fa {{ $branch['icon'] }}"></i> {{ $branch['title'] }}</div>
                    @foreach($branch['units'] as $unit)
                        <div class="org-unit-item" onclick="openPejabatModal('{{ $unit['modal_role'] }}', '{{ $unit['modal_head'] }}', '{{ $unit['modal_rank'] }}', '{{ $unit['modal_desc'] }}')">
                            <div>
                                <div class="u-role">{{ $unit['code'] }}</div>
                                <div class="u-name">{{ $unit['name'] }}</div>
                            </div>
                            <i class="fa fa-info-circle org-info-icon"></i>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div id="org-view-list" class="is-hidden">
        <div class="content-card">
            <div class="org-search-wrap">
                <input type="text" id="unitSearchInput" class="org-search-input" onkeyup="filterUnitList()" placeholder="Cari nama unit kerja atau jabatan...">
            </div>
            <div id="unitCardsContainer" class="misi-list">
                @foreach($profilData['org_unit_list'] as $unit)
                    <x-public.info-card
                        :icon="$unit['icon']"
                        :title="$unit['title']"
                        :desc="$unit['desc']"
                        :searchable="true"
                        onclick="openPejabatModal('{{ $unit['modal_role'] }}', '{{ $unit['modal_head'] }}', '{{ $unit['modal_rank'] }}', '{{ $unit['modal_desc'] }}')"
                    />
                @endforeach
            </div>
        </div>
    </div>
</div>

