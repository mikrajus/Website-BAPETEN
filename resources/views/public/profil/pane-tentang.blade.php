<div class="tab-pane {{ $tab === 'tentang' ? 'active' : '' }}" id="pane-tentang">
    <div class="tentang-grid">
        <div class="subnav-card">
            @foreach($profilData['sub_tabs'] as $subKey => $subLabel)
                <button type="button" class="subnav-btn {{ $sub === $subKey ? 'active' : '' }}" onclick="switchSubTab('{{ $subKey }}', this)">
                    <span>{{ $subLabel }}</span> <i class="fa fa-angle-right"></i>
                </button>
            @endforeach
        </div>

        <div class="content-card">
            <div class="sub-pane {{ $sub === 'sejarah' ? 'active' : '' }}" id="sub-sejarah">
                <h2>Sejarah</h2>
                <p>
                    Pengawasan ketenaganukliran di Indonesia bermula dari pembentukan Panitia Negara untuk Penyelidikan Radioaktivitet pada tahun 1954 yang bertugas menyelidiki kemungkinan adanya jatuhan radioaktif dari uji coba senjata nuklir di Samudera Pasifik.
                </p>
                <p>
                    Seiring berkembangnya pemanfaatan teknologi nuklir di bidang kesehatan, industri, dan penelitian, Pemerintah mengesahkan <strong>Undang-Undang Nomor 10 Tahun 1997 tentang Ketenaganukliran</strong> yang secara tegas memisahkan fungsi pelaksanaan pemanfaatan tenaga nuklir (BATAN) dengan fungsi pengawasan tenaga nuklir guna menjamin independensi dan objektivitas pengawasan keselamatan nuklir sesuai standar IAEA.
                </p>
                <p>
                    Sebagai tindak lanjut amanat undang-undang tersebut, <strong>Badan Pengawas Tenaga Nuklir (BAPETEN)</strong> resmi dibentuk melalui Keputusan Presiden Nomor 76 Tahun 1998 dan mulai beroperasi secara efektif pada tanggal <strong>8 Mei 1998</strong>.
                </p>

                <div class="history-timeline">
                    @foreach($profilData['timeline'] as $item)
                        <div class="ht-item">
                            <div class="ht-year">{{ $item['year'] }}</div>
                            <div class="ht-text">{{ $item['text'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="sub-pane {{ $sub === 'visi-misi' ? 'active' : '' }}" id="sub-visi-misi">
                <h2>Visi dan Misi</h2>
                <div class="visi-quote">
                    "Menjadi Badan Pengawas Tenaga Nuklir yang Andal, Kredibel, dan Terpercaya dalam Mewujudkan Keselamatan, Keamanan, dan Garda Aman Nuklir untuk Mendukung Indonesia Maju."
                </div>
                <h3 class="section-sub-heading">Misi BAPETEN</h3>
                <div class="misi-list">
                    @foreach($profilData['misi'] as $misi)
                        <x-public.info-card :badge="$misi['badge']" :title="$misi['title']" :desc="$misi['desc']" />
                    @endforeach
                </div>
            </div>

            <div class="sub-pane {{ $sub === 'tugas-fungsi' ? 'active' : '' }}" id="sub-tugas-fungsi">
                <h2>Tugas dan Fungsi</h2>
                <p>
                    Berdasarkan Peraturan Presiden dan ketentuan perundang-undangan di bidang ketenaganukliran, BAPETEN mempunyai tugas melaksanakan pengawasan terhadap segala kegiatan pemanfaatan tenaga nuklir dengan menyelenggarakan <strong>peraturan, perizinan, dan inspeksi</strong>.
                </p>
                <div class="misi-list mt-18">
                    @foreach($profilData['tugas_fungsi'] as $tf)
                        <x-public.info-card :icon="$tf['icon']" :title="$tf['title']" :desc="$tf['desc']" />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

