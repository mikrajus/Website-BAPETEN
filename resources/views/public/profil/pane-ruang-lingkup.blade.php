{{--
    Menu Tab Profil: Ruang Lingkup
    Menampilkan konten Ruang Lingkup Kegiatan yang ditarik langsung dari tabel `post` (menu_id = 55)
    beserta sub-menu di bawahnya apabila tersedia di database.
--}}
<div class="tab-pane {{ $tab === 'ruang-lingkup' ? 'active' : '' }}" id="pane-ruang-lingkup">
    <div class="content-card rl-card">
        <div class="section-kicker">Cakupan Pengawasan Ketenaganukliran</div>
        <h2 class="sejarah-title">{{ $profilData['ruang_lingkup']['title'] }}</h2>
        <div class="tf-divider"></div>

        <div class="profil-db-content">
            {!! $profilData['ruang_lingkup']['content_html'] !!}
        </div>

        @if (! empty($profilData['ruang_lingkup']['sub_sections']))
            @foreach ($profilData['ruang_lingkup']['sub_sections'] as $subSec)
                <div class="tf-divider" style="margin-top: 24px;"></div>
                <h3 class="rl-heading">{{ $subSec['title'] }}</h3>
                <div class="profil-db-content">
                    {!! $subSec['content_html'] !!}
                </div>
            @endforeach
        @endif
    </div>
</div>
