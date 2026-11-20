{{-- Sub-tab Sejarah BAPETEN (data dari tabel `post` menu_id = 51) --}}
<div class="sub-pane {{ $sub === 'sejarah' ? 'active' : '' }}" id="sub-sejarah">
    <div class="content-card">
        <div class="section-kicker">Latar Belakang &amp; Landasan Historis</div>
        <h2 class="sejarah-title">{{ $profilData['sejarah']['title'] }}</h2>
        <div class="tf-divider"></div>

        <div class="profil-db-content">
            {!! $profilData['sejarah']['content_html'] !!}
        </div>
    </div>
</div>
