{{--
    Menu Tab Profil: Ruang Lingkup
    Menampilkan Lingkup Kegiatan (Pembuatan Peraturan, Perizinan, Inspeksi)
    serta Kegiatan Penunjang Pengawasan BAPETEN.
    Data sumber: ProfileContentService::ruangLingkup()
--}}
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

