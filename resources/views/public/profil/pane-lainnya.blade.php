<div class="tab-pane {{ $tab === 'ruang-lingkup' ? 'active' : '' }}" id="pane-ruang-lingkup">
    <div class="content-card">
        <h2>Ruang Lingkup Pengawasan BAPETEN</h2>
        <p>
            Sesuai Undang-Undang Nomor 10 Tahun 1997 tentang Ketenaganukliran, pengawasan BAPETEN dilaksanakan melalui <strong>3 Pilar Utama Pengawasan</strong> terhadap seluruh instalasi nuklir, fasilitas radiasi kesehatan (radiodiagnostik, radioterapi, kedokteran nuklir), serta fasilitas radiasi industri dan penelitian:
        </p>
        <div class="org-branches-grid mt-24">
            @foreach($profilData['ruang_lingkup'] as $pilar)
                <div class="org-branch-col">
                    <div class="org-branch-title">{{ $pilar['title'] }}</div>
                    <p class="pilar-desc">{{ $pilar['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="tab-pane {{ $tab === 'arti-logo' ? 'active' : '' }}" id="pane-arti-logo">
    <div class="content-card">
        <h2>Makna &amp; Filosofi Lambang BAPETEN</h2>
        <div class="logo-philosophy-head">
            <div class="logo-preview-frame">
                <img src="{{ asset('assets/img/logo_bapeten.jpg') }}" alt="Lambang BAPETEN" class="logo-preview-img">
            </div>
            <div class="logo-philosophy-intro">
                <p>
                    Lambang BAPETEN merepresentasikan keteguhan, kewaspadaan, dan profesionalisme dalam mengawasi pemanfaatan tenaga nuklir di seluruh wilayah Negara Kesatuan Republik Indonesia.
                </p>
            </div>
        </div>
        <div class="misi-list">
            @foreach($profilData['arti_logo'] as $logo)
                <x-public.info-card :badge="$logo['badge']" :tone="$logo['tone']" :title="$logo['title']" :desc="$logo['desc']" />
            @endforeach
        </div>
    </div>
</div>

<div class="tab-pane {{ $tab === 'program-prioritas' ? 'active' : '' }}" id="pane-program-prioritas">
    <div class="content-card">
        <h2>Program Prioritas Strategis BAPETEN</h2>
        <p>Program strategis BAPETEN disusun untuk mendukung Rencana Pembangunan Jangka Menengah Nasional (RPJMN) dan kesiapan infrastruktur pengawasan nuklir masa depan:</p>
        <div class="misi-list mt-20">
            @foreach($profilData['program_prioritas'] as $prog)
                <x-public.info-card :badge="$prog['badge']" :title="$prog['title']" :desc="$prog['desc']" />
            @endforeach
        </div>
    </div>
</div>

