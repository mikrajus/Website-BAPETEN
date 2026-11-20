{{-- Sub-tab Tugas Pokok dan Fungsi BAPETEN (data dari tabel `post` menu_id = 52) --}}
<div class="sub-pane {{ $sub === 'tugas-fungsi' ? 'active' : '' }}" id="sub-tugas-fungsi">
    <div class="content-card">
        <div class="section-kicker">Mandat Perundang-Undangan</div>
        <h2 class="sejarah-title">{{ $profilData['tugas_fungsi']['title'] }}</h2>
        <div class="tf-divider"></div>

        <div class="profil-db-content">
            {!! $profilData['tugas_fungsi']['content_html'] !!}
        </div>
    </div>
</div>
