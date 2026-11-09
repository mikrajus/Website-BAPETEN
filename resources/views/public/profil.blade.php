@extends('layouts.public')

@section('title', 'Profil Institusi — BAPETEN')

@push('styles')
<style>
    .page-hero {
        background: linear-gradient(135deg, #0b3d6b 0%, #072849 100%);
        color: #ffffff;
        padding: 42px 0 38px;
        border-bottom: 4px solid #f59e0b;
    }
    .hero-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.14);
        color: #93c5fd;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 12px;
        border-radius: 99px;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .page-hero h1 {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 10px;
        line-height: 1.25;
    }
    .page-hero p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.85);
        max-width: 780px;
        line-height: 1.65;
    }

    /* Main Tabs Bar */
    .profil-tabs-bar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .profil-tabs-nav {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding: 12px 0;
    }
    .ptab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #475569;
        background: transparent;
        border: 1px solid transparent;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.18s;
    }
    .ptab-btn:hover {
        background: #f1f5f9;
        color: var(--bapeten-navy);
    }
    .ptab-btn.active {
        background: var(--bapeten-navy);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(11, 61, 107, 0.2);
    }

    .profil-body {
        padding: 36px 0 40px;
        background: #f8fafc;
        min-height: 540px;
    }
    .tab-pane {
        display: none;
    }
    .tab-pane.active {
        display: block;
    }

    /* Sub-navigation Layout for Tentang BAPETEN */
    .tentang-grid {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 28px;
        align-items: start;
    }
    .subnav-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }
    .subnav-btn {
        width: 100%;
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-radius: 8px;
        border: none;
        background: transparent;
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        font-family: inherit;
        margin-bottom: 4px;
        transition: all 0.15s;
    }
    .subnav-btn:last-child { margin-bottom: 0; }
    .subnav-btn:hover {
        background: #f1f5f9;
        color: var(--bapeten-navy);
    }
    .subnav-btn.active {
        background: #eff6ff;
        color: var(--bapeten-navy);
        font-weight: 800;
        border-left: 4px solid var(--bapeten-navy);
    }

    .content-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 32px 36px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .content-card h2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f1f5f9;
    }
    .content-card p {
        font-size: 14.2px;
        color: #334155;
        line-height: 1.78;
        margin-bottom: 16px;
    }
    .sub-pane { display: none; }
    .sub-pane.active { display: block; }

    /* Timeline in Sejarah */
    .history-timeline {
        margin-top: 22px;
        border-left: 3px solid var(--bapeten-navy);
        padding-left: 22px;
    }
    .ht-item {
        position: relative;
        margin-bottom: 20px;
    }
    .ht-item::before {
        content: "";
        position: absolute;
        left: -30px;
        top: 5px;
        width: 13px;
        height: 13px;
        border-radius: 50%;
        background: #f59e0b;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 2px var(--bapeten-navy);
    }
    .ht-year {
        font-size: 13px;
        font-weight: 800;
        color: var(--bapeten-navy);
        margin-bottom: 2px;
    }
    .ht-text {
        font-size: 13.5px;
        color: #475569;
    }

    /* Visi Misi Box */
    .visi-quote {
        background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
        border-left: 5px solid var(--bapeten-navy);
        padding: 22px 24px;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        color: #0b3d6b;
        line-height: 1.6;
        margin-bottom: 26px;
    }
    .misi-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .misi-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
        display: flex;
        gap: 14px;
    }
    .misi-num {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--bapeten-navy);
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Struktur Organisasi */
    .org-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 14px;
    }
    .org-mode-btns {
        display: inline-flex;
        background: #e2e8f0;
        padding: 4px;
        border-radius: 9px;
    }
    .org-mode-btn {
        border: none;
        background: transparent;
        padding: 8px 18px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        font-family: inherit;
    }
    .org-mode-btn.active {
        background: #ffffff;
        color: var(--bapeten-navy);
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }

    .org-tree-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 32px 24px;
        text-align: center;
    }
    .org-node-head {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        background: linear-gradient(135deg, #0b3d6b 0%, #124e82 100%);
        color: #ffffff;
        padding: 16px 26px;
        border-radius: 12px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(11, 61, 107, 0.22);
        margin-bottom: 28px;
        text-align: left;
        transition: transform 0.18s;
    }
    .org-node-head:hover {
        transform: translateY(-2px);
    }
    .org-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        border: 2px solid #f59e0b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .org-branches-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        text-align: left;
    }
    .org-branch-col {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-top: 4px solid var(--bapeten-navy);
        border-radius: 10px;
        padding: 18px;
    }
    .org-branch-title {
        font-size: 14px;
        font-weight: 800;
        color: var(--bapeten-navy);
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e2e8f0;
    }
    .org-unit-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: all 0.15s;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .org-unit-item:hover {
        border-color: var(--bapeten-navy);
        background: #eff6ff;
    }
    .org-unit-item .u-role {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
    }
    .org-unit-item .u-name {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }

    /* Pejabat Modal (Page 8 PDF) */
    .pejabat-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.65);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2600;
        padding: 20px;
    }
    .pejabat-modal-backdrop.open { display: flex; }
    .pejabat-modal {
        background: #ffffff;
        width: 100%;
        max-width: 580px;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0,0,0,0.3);
    }
    .pm-header {
        background: var(--bapeten-navy);
        color: #ffffff;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .pm-body {
        padding: 24px;
    }

    @media (max-width: 900px) {
        .tentang-grid { grid-template-columns: 1fr; }
        .misi-list { grid-template-columns: 1fr; }
        .org-branches-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

    <!-- ─── PAGE HERO ───────────────────────────────────────────────────── -->
    <section class="page-hero">
        <div class="container">
            <span class="hero-badge">PROFIL INSTITUSI</span>
            <h1>Profil Resmi Badan Pengawas Tenaga Nuklir (BAPETEN)</h1>
            <p>
                Lembaga Pemerintah Nonkementerian yang bertugas melaksanakan pengawasan pemanfaatan tenaga nuklir di Indonesia demi keselamatan, keamanan, dan ketenteraman masyarakat.
            </p>
        </div>
    </section>

    <!-- ─── MAIN TABS BAR ───────────────────────────────────────────────── -->
    <div class="profil-tabs-bar">
        <div class="container">
            <div class="profil-tabs-nav">
                <button type="button" class="ptab-btn {{ $tab === 'tentang' ? 'active' : '' }}" onclick="switchProfilTab('tentang', this)">
                    <i class="fa fa-building-o"></i> Tentang BAPETEN
                </button>
                <button type="button" class="ptab-btn {{ $tab === 'struktur' ? 'active' : '' }}" onclick="switchProfilTab('struktur', this)">
                    <i class="fa fa-sitemap"></i> Struktur Organisasi
                </button>
                <button type="button" class="ptab-btn {{ $tab === 'ruang-lingkup' ? 'active' : '' }}" onclick="switchProfilTab('ruang-lingkup', this)">
                    <i class="fa fa-shield"></i> Ruang Lingkup
                </button>
                <button type="button" class="ptab-btn {{ $tab === 'arti-logo' ? 'active' : '' }}" onclick="switchProfilTab('arti-logo', this)">
                    <i class="fa fa-certificate"></i> Arti Logo
                </button>
                <button type="button" class="ptab-btn {{ $tab === 'program-prioritas' ? 'active' : '' }}" onclick="switchProfilTab('program-prioritas', this)">
                    <i class="fa fa-bullseye"></i> Program Prioritas
                </button>
            </div>
        </div>
    </div>

    <!-- ─── PROFIL BODY ─────────────────────────────────────────────────── -->
    <section class="profil-body">
        <div class="container">

            <!-- TAB 1: TENTANG BAPETEN (PAGES 3, 4, 5) -->
            <div class="tab-pane {{ $tab === 'tentang' ? 'active' : '' }}" id="pane-tentang">
                <div class="tentang-grid">
                    <div class="subnav-card">
                        <button type="button" class="subnav-btn {{ $sub === 'sejarah' ? 'active' : '' }}" onclick="switchSubTab('sejarah', this)">
                            <span>Sejarah</span> <i class="fa fa-angle-right"></i>
                        </button>
                        <button type="button" class="subnav-btn {{ $sub === 'visi-misi' ? 'active' : '' }}" onclick="switchSubTab('visi-misi', this)">
                            <span>Visi Misi</span> <i class="fa fa-angle-right"></i>
                        </button>
                        <button type="button" class="subnav-btn {{ $sub === 'tugas-fungsi' ? 'active' : '' }}" onclick="switchSubTab('tugas-fungsi', this)">
                            <span>Tugas dan Fungsi</span> <i class="fa fa-angle-right"></i>
                        </button>
                    </div>

                    <div class="content-card">
                        <!-- SUB 1: SEJARAH (PAGE 3) -->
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
                                <div class="ht-item">
                                    <div class="ht-year">1954 — Panitia Negara Penyelidikan Radioaktivitet</div>
                                    <div class="ht-text">Pembentukan tim nasional pertama pemantau radioaktivitas lingkungan di Indonesia.</div>
                                </div>
                                <div class="ht-item">
                                    <div class="ht-year">1964 — UU No. 31 Tahun 1964 tentang Ketentuan-Ketentuan Pokok Tenaga Atom</div>
                                    <div class="ht-text">Payung hukum awal pemanfaatan dan pengaturan tenaga atom nasional.</div>
                                </div>
                                <div class="ht-item">
                                    <div class="ht-year">1997 — UU No. 10 Tahun 1997 tentang Ketenaganukliran</div>
                                    <div class="ht-text">Pemisahan kelembagaan antara badan pelaksana (promosi/riset) dan badan pengawas independen.</div>
                                </div>
                                <div class="ht-item">
                                    <div class="ht-year">1998 — Berdirinya BAPETEN (Keppres No. 76 Tahun 1998)</div>
                                    <div class="ht-text">BAPETEN resmi berdiri sebagai LPND/LPNK yang bertanggung jawab langsung kepada Presiden RI.</div>
                                </div>
                            </div>
                        </div>

                        <!-- SUB 2: VISI MISI (PAGE 4) -->
                        <div class="sub-pane {{ $sub === 'visi-misi' ? 'active' : '' }}" id="sub-visi-misi">
                            <h2>Visi dan Misi</h2>
                            <div class="visi-quote">
                                "Menjadi Badan Pengawas Tenaga Nuklir yang Andal, Kredibel, dan Terpercaya dalam Mewujudkan Keselamatan, Keamanan, dan Garda Aman Nuklir untuk Mendukung Indonesia Maju."
                            </div>
                            <h3 style="font-size:17px;font-weight:800;margin-bottom:14px;color:#0f172a;">Misi BAPETEN</h3>
                            <div class="misi-list">
                                <div class="misi-card">
                                    <div class="misi-num">1</div>
                                    <div>
                                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Penguatan Regulasi &amp; Standar</div>
                                        <div style="font-size:13px;color:#475569;">Menyusun dan menetapkan regulasi ketenaganukliran yang komprehensif, adaptif, dan selaras dengan standar keselamatan internasional.</div>
                                    </div>
                                </div>
                                <div class="misi-card">
                                    <div class="misi-num">2</div>
                                    <div>
                                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Perizinan &amp; Inspeksi Prima</div>
                                        <div style="font-size:13px;color:#475569;">Melaksanakan layanan perizinan berbasis risiko (B@LIS) dan inspeksi pengawasan yang objektif, transparan, serta tepat waktu.</div>
                                    </div>
                                </div>
                                <div class="misi-card">
                                    <div class="misi-num">3</div>
                                    <div>
                                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Kesiapsiagaan Darurat Nuklir</div>
                                        <div style="font-size:13px;color:#475569;">Meningkatkan infrastruktur deteksi dini, keamanan sumber radioaktif, dan kesiapsiagaan tanggap darurat nuklir nasional.</div>
                                    </div>
                                </div>
                                <div class="misi-card">
                                    <div class="misi-num">4</div>
                                    <div>
                                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Tata Kelola Birokrasi Bersih</div>
                                        <div style="font-size:13px;color:#475569;">Mewujudkan tata kelola pemerintahan yang bersih, akuntabel, dan bebas korupsi melalui pembangunan Zona Integritas WBK/WBBM.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SUB 3: TUGAS DAN FUNGSI (PAGE 5) -->
                        <div class="sub-pane {{ $sub === 'tugas-fungsi' ? 'active' : '' }}" id="sub-tugas-fungsi">
                            <h2>Tugas dan Fungsi</h2>
                            <p>
                                Berdasarkan Peraturan Presiden dan ketentuan perundang-undangan di bidang ketenaganukliran, BAPETEN mempunyai tugas melaksanakan pengawasan terhadap segala kegiatan pemanfaatan tenaga nuklir dengan menyelenggarakan <strong>peraturan, perizinan, dan inspeksi</strong>.
                            </p>
                            <div class="misi-list" style="margin-top:18px;">
                                <div class="misi-card">
                                    <div class="misi-num"><i class="fa fa-gavel"></i></div>
                                    <div>
                                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Perumusan Kebijakan Nasional</div>
                                        <div style="font-size:13px;color:#475569;">Perumusan kebijakan dan strategi nasional di bidang pengawasan pemanfaatan tenaga nuklir.</div>
                                    </div>
                                </div>
                                <div class="misi-card">
                                    <div class="misi-num"><i class="fa fa-check-square-o"></i></div>
                                    <div>
                                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Penyelenggaraan Perizinan</div>
                                        <div style="font-size:13px;color:#475569;">Evaluasi keselamatan dan penerbitan izin bagi instalasi nuklir serta fasilitas radiasi di bidang medis dan industri.</div>
                                    </div>
                                </div>
                                <div class="misi-card">
                                    <div class="misi-num"><i class="fa fa-search"></i></div>
                                    <div>
                                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Pelaksanaan Inspeksi &amp; Penegakan</div>
                                        <div style="font-size:13px;color:#475569;">Pemeriksaan kepatuhan fasilitas terhadap syarat keselamatan radiasi dan keamanan bahan nuklir.</div>
                                    </div>
                                </div>
                                <div class="misi-card">
                                    <div class="misi-num"><i class="fa fa-shield"></i></div>
                                    <div>
                                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Garda Aman (Safeguards)</div>
                                        <div style="font-size:13px;color:#475569;">Pelaksanaan verifikasi dan akuntansi bahan nuklir untuk memastikan pemanfaatan semata-mata bagi tujuan damai.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: STRUKTUR ORGANISASI (PAGES 6, 7, 8) -->
            <div class="tab-pane {{ $tab === 'struktur' ? 'active' : '' }}" id="pane-struktur">
                <div class="org-toolbar">
                    <div>
                        <h2 style="font-size:22px;font-weight:800;color:#0f172a;">Struktur Organisasi BAPETEN</h2>
                        <p style="font-size:13.5px;color:#64748b;">Klik pada unit kerja atau nama pejabat untuk melihat profil lengkap pejabat.</p>
                    </div>
                    <div class="org-mode-btns">
                        <button type="button" class="org-mode-btn active" onclick="toggleOrgView('visual', this)">Bagan Visual</button>
                        <button type="button" class="org-mode-btn" onclick="toggleOrgView('list', this)">Daftar Unit Kerja</button>
                    </div>
                </div>

                <!-- Bagan Visual (Page 6) -->
                <div id="org-view-visual" class="org-tree-box">
                    <div class="org-node-head" onclick="openPejabatModal('Plt. Kepala BAPETEN', 'Sugeng Sumbarjo, M.Eng.', 'Pembina Utama Madya (IV/d)', 'Memimpin pelaksanaan tugas dan fungsi pengawasan tenaga nuklir nasional secara keseluruhan.')">
                        <div class="org-avatar"><i class="fa fa-user"></i></div>
                        <div>
                            <div style="font-size:11px;font-weight:800;color:#fcd34d;letter-spacing:0.6px;">PIMPINAN TERTINGGI</div>
                            <div style="font-size:17px;font-weight:800;">KEPALA BAPETEN</div>
                            <div style="font-size:12.5px;opacity:0.9;">Sugeng Sumbarjo, M.Eng. • Klik untuk detail profil</div>
                        </div>
                    </div>

                    <div class="org-branches-grid">
                        <!-- Sekretariat Utama -->
                        <div class="org-branch-col">
                            <div class="org-branch-title"><i class="fa fa-building"></i> SEKRETARIAT UTAMA</div>
                            <div class="org-unit-item" onclick="openPejabatModal('Biro Perencanaan, Informasi, dan Keuangan', 'Kepala Biro PIK', 'Eselon II.a', 'Koordinasi perencanaan strategis, pengelolaan anggaran, dan sistem informasi pengawasan.')">
                                <div>
                                    <div class="u-role">BIRO PIK</div>
                                    <div class="u-name">Biro Perencanaan, Informasi &amp; Keuangan</div>
                                </div>
                                <i class="fa fa-info-circle" style="color:#0b3d6b;"></i>
                            </div>
                            <div class="org-unit-item" onclick="openPejabatModal('Biro Hukum, Kerja Sama, dan Komunikasi Publik', 'Kepala Biro BHKK', 'Eselon II.a', 'Penyusunan produk hukum, hubungan internasional, dan kehumasan BAPETEN.')">
                                <div>
                                    <div class="u-role">BIRO BHKK</div>
                                    <div class="u-name">Biro Hukum, Kerja Sama &amp; Komunikasi Publik</div>
                                </div>
                                <i class="fa fa-info-circle" style="color:#0b3d6b;"></i>
                            </div>
                            <div class="org-unit-item" onclick="openPejabatModal('Biro Organisasi dan Umum', 'Kepala Biro BOU', 'Eselon II.a', 'Pengelolaan SDM aparatur, tata laksana organisasi, dan layanan umum.')">
                                <div>
                                    <div class="u-role">BIRO BOU</div>
                                    <div class="u-name">Biro Organisasi dan Umum</div>
                                </div>
                                <i class="fa fa-info-circle" style="color:#0b3d6b;"></i>
                            </div>
                        </div>

                        <!-- Deputi Perizinan dan Inspeksi -->
                        <div class="org-branch-col">
                            <div class="org-branch-title"><i class="fa fa-check-circle"></i> DEPUTI PERIZINAN &amp; INSPEKSI</div>
                            <div class="org-unit-item" onclick="openPejabatModal('Direktorat Perizinan FRZR (DPFRZR)', 'Direktur DPFRZR', 'Eselon II.a', 'Pelayanan perizinan fasilitas radiasi dan zat radioaktif bidang kesehatan dan industri.')">
                                <div>
                                    <div class="u-role">DIREKTORAT DPFRZR</div>
                                    <div class="u-name">Direktorat Perizinan Fasilitas Radiasi &amp; Zat Radioaktif</div>
                                </div>
                                <i class="fa fa-info-circle" style="color:#0b3d6b;"></i>
                            </div>
                            <div class="org-unit-item" onclick="openPejabatModal('Direktorat Perizinan IBN (DPIBN)', 'Direktur DPIBN', 'Eselon II.a', 'Evaluasi dan perizinan tapak, konstruksi, komisioning, dan operasi instalasi nuklir.')">
                                <div>
                                    <div class="u-role">DIREKTORAT DPIBN</div>
                                    <div class="u-name">Direktorat Perizinan Instalasi &amp; Bahan Nuklir</div>
                                </div>
                                <i class="fa fa-info-circle" style="color:#0b3d6b;"></i>
                            </div>
                            <div class="org-unit-item" onclick="openPejabatModal('Direktorat Inspeksi FRZR & IBN', 'Direktur Inspeksi', 'Eselon II.a', 'Inspeksi keselamatan radiasi, pengamanan sumber radioaktif, dan verifikasi safeguards.')">
                                <div>
                                    <div class="u-role">DIREKTORAT INSPEKSI</div>
                                    <div class="u-name">Direktorat Inspeksi FRZR &amp; IBN</div>
                                </div>
                                <i class="fa fa-info-circle" style="color:#0b3d6b;"></i>
                            </div>
                        </div>

                        <!-- Deputi Pengkajian Keselamatan Nuklir -->
                        <div class="org-branch-col">
                            <div class="org-branch-title"><i class="fa fa-flask"></i> DEPUTI PENGKAJIAN KESELAMATAN</div>
                            <div class="org-unit-item" onclick="openPejabatModal('Direktorat Pengaturan Pengawasan (DP2FRZR & DP2IBN)', 'Direktur Pengaturan', 'Eselon II.a', 'Perumusan peraturan Badan (Perba) dan standar keselamatan ketenaganukliran.')">
                                <div>
                                    <div class="u-role">DIREKTORAT PENGATURAN</div>
                                    <div class="u-name">Direktorat Pengaturan Fasilitas Radiasi &amp; Instalasi Nuklir</div>
                                </div>
                                <i class="fa fa-info-circle" style="color:#0b3d6b;"></i>
                            </div>
                            <div class="org-unit-item" onclick="openPejabatModal('Direktorat Keteknikan dan Kesiapsiagaan Nuklir (DKKN)', 'Direktur DKKN', 'Eselon II.a', 'Pengelolaan pusat tanggap darurat nuklir nasional (NDSC) dan portal deteksi radiasi RPM.')">
                                <div>
                                    <div class="u-role">DIREKTORAT DKKN</div>
                                    <div class="u-name">Direktorat Keteknikan &amp; Kesiapsiagaan Nuklir</div>
                                </div>
                                <i class="fa fa-info-circle" style="color:#0b3d6b;"></i>
                            </div>
                            <div class="org-unit-item" onclick="openPejabatModal('Pusat Pengkajian (P2STPIBN & P2STPFRZR)', 'Kepala Pusat Pengkajian', 'Eselon II.a', 'Pengkajian ilmiah dan teknis keselamatan reaktor, limbah radioaktif, dan paparan radiasi.')">
                                <div>
                                    <div class="u-role">PUSAT PENGKAJIAN</div>
                                    <div class="u-name">Pusat Pengkajian Sistem &amp; Teknologi Pengawasan</div>
                                </div>
                                <i class="fa fa-info-circle" style="color:#0b3d6b;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Unit Kerja (Page 7) -->
                <div id="org-view-list" style="display:none;">
                    <div class="content-card">
                        <div style="margin-bottom:18px;">
                            <input type="text" id="unitSearchInput" onkeyup="filterUnitList()" placeholder="Cari nama unit kerja atau jabatan..." style="width:100%;padding:11px 16px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;">
                        </div>
                        <div id="unitCardsContainer" class="misi-list">
                            <div class="misi-card unit-searchable" onclick="openPejabatModal('Sekretariat Utama', 'Sekretaris Utama BAPETEN', 'Eselon I.a', 'Koordinasi pelaksanaan tugas, pembinaan, dan pemberian dukungan administrasi kepada seluruh unit organisasi di lingkungan BAPETEN.')" style="cursor:pointer;">
                                <div class="misi-num"><i class="fa fa-user-tie"></i></div>
                                <div>
                                    <div style="font-weight:800;font-size:14.5px;color:#0b3d6b;">Sekretariat Utama</div>
                                    <div style="font-size:12.5px;color:#64748b;">Koordinasi Administrasi, Hukum, Perencanaan &amp; SDM</div>
                                </div>
                            </div>
                            <div class="misi-card unit-searchable" onclick="openPejabatModal('Deputi Bidang Perizinan dan Inspeksi', 'Deputi Perizinan & Inspeksi', 'Eselon I.a', 'Perumusan dan pelaksanaan kebijakan di bidang perizinan dan inspeksi instalasi nuklir serta fasilitas radiasi.')" style="cursor:pointer;">
                                <div class="misi-num"><i class="fa fa-check"></i></div>
                                <div>
                                    <div style="font-weight:800;font-size:14.5px;color:#0b3d6b;">Deputi Bidang Perizinan dan Inspeksi</div>
                                    <div style="font-size:12.5px;color:#64748b;">DPFRZR, DPIBN, Direktorat Inspeksi FRZR &amp; IBN</div>
                                </div>
                            </div>
                            <div class="misi-card unit-searchable" onclick="openPejabatModal('Deputi Bidang Pengkajian Keselamatan Nuklir', 'Deputi Pengkajian Keselamatan Nuklir', 'Eselon I.a', 'Penyelenggaraan pengkajian ilmiah, perumusan regulasi, dan kesiapsiagaan darurat nuklir.')" style="cursor:pointer;">
                                <div class="misi-num"><i class="fa fa-flask"></i></div>
                                <div>
                                    <div style="font-weight:800;font-size:14.5px;color:#0b3d6b;">Deputi Bidang Pengkajian Keselamatan Nuklir</div>
                                    <div style="font-size:12.5px;color:#64748b;">P2STPIBN, P2STPFRZR, DP2IBN, DP2FRZR, DKKN</div>
                                </div>
                            </div>
                            <div class="misi-card unit-searchable" onclick="openPejabatModal('Inspektorat & Balai Diklat', 'Inspektur & Kepala BDL', 'Eselon II.a', 'Pengawasan intern akuntabilitas kinerja serta penyelenggaraan pendidikan dan pelatihan ketenaganukliran.')" style="cursor:pointer;">
                                <div class="misi-num"><i class="fa fa-graduation-cap"></i></div>
                                <div>
                                    <div style="font-weight:800;font-size:14.5px;color:#0b3d6b;">Inspektorat &amp; Balai Pendidikan dan Pelatihan</div>
                                    <div style="font-size:12.5px;color:#64748b;">Pengawasan Intern &amp; Pengembangan Kompetensi SDM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: RUANG LINGKUP (PAGE 9) -->
            <div class="tab-pane {{ $tab === 'ruang-lingkup' ? 'active' : '' }}" id="pane-ruang-lingkup">
                <div class="content-card">
                    <h2>Ruang Lingkup Pengawasan BAPETEN</h2>
                    <p>
                        Sesuai Undang-Undang Nomor 10 Tahun 1997 tentang Ketenaganukliran, pengawasan BAPETEN dilaksanakan melalui <strong>3 Pilar Utama Pengawasan</strong> terhadap seluruh instalasi nuklir, fasilitas radiasi kesehatan (radiodiagnostik, radioterapi, kedokteran nuklir), serta fasilitas radiasi industri dan penelitian:
                    </p>
                    <div class="org-branches-grid" style="margin-top:24px;">
                        <div class="org-branch-col">
                            <div class="org-branch-title">1. PERATURAN (REGULASI)</div>
                            <p style="font-size:13.2px;color:#475569;">
                                Penyusunan Peraturan Pemerintah dan Peraturan BAPETEN (Perba) mengenai keselamatan radiasi, keamanan zat radioaktif, pertanggungjawaban kerugian nuklir, serta pengelolaan limbah radioaktif.
                            </p>
                        </div>
                        <div class="org-branch-col">
                            <div class="org-branch-title">2. PERIZINAN (LICENSING)</div>
                            <p style="font-size:13.2px;color:#475569;">
                                Setiap pemanfaatan tenaga nuklir wajib memiliki izin BAPETEN melalui evaluasi keselamatan yang ketat dan sertifikasi kompetensi bagi Petugas Proteksi Radiasi (PPR) serta pekerja radiasi.
                            </p>
                        </div>
                        <div class="org-branch-col">
                            <div class="org-branch-title">3. INSPEKSI (INSPECTION)</div>
                            <p style="font-size:13.2px;color:#475569;">
                                Pemeriksaan berkala maupun sewaktu-waktu oleh Inspektur Keselamatan Nuklir untuk memastikan pemegang izin mematuhi seluruh persyaratan keselamatan, keamanan, dan safeguards.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: ARTI LOGO (PAGE 10) -->
            <div class="tab-pane {{ $tab === 'arti-logo' ? 'active' : '' }}" id="pane-arti-logo">
                <div class="content-card">
                    <h2>Makna &amp; Filosofi Lambang BAPETEN</h2>
                    <div style="display:flex;align-items:center;gap:32px;flex-wrap:wrap;margin-bottom:24px;">
                        <div style="width:140px;height:140px;border-radius:20px;background:#ffffff;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 10px 25px rgba(11,61,107,0.12);padding:12px;">
                            <img src="{{ asset('assets/img/logo_bapeten.jpg') }}" alt="Lambang BAPETEN" style="width:100%;height:100%;object-fit:contain;">
                        </div>
                        <div style="flex:1;min-width:260px;">
                            <p style="margin-bottom:8px;">
                                Lambang BAPETEN merepresentasikan keteguhan, kewaspadaan, dan profesionalisme dalam mengawasi pemanfaatan tenaga nuklir di seluruh wilayah Negara Kesatuan Republik Indonesia.
                            </p>
                        </div>
                    </div>
                    <div class="misi-list">
                        <div class="misi-card">
                            <div class="misi-num" style="background:#f59e0b;">A</div>
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Lintasan Orbit Elektron &amp; Inti Atom</div>
                                <div style="font-size:13px;color:#475569;">Melambangkan ilmu pengetahuan dan teknologi ketenaganukliran yang diawasi secara presisi demi kesejahteraan bangsa.</div>
                            </div>
                        </div>
                        <div class="misi-card">
                            <div class="misi-num" style="background:#0b3d6b;">B</div>
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Perisai Lingkaran Pelindung</div>
                                <div style="font-size:13px;color:#475569;">Melambangkan fungsi perlindungan terhadap pekerja, masyarakat, dan lingkungan hidup dari potensi bahaya radiasi.</div>
                            </div>
                        </div>
                        <div class="misi-card">
                            <div class="misi-num" style="background:#1d4ed8;">C</div>
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Warna Biru Tua (Navy)</div>
                                <div style="font-size:13px;color:#475569;">Melambangkan kedalaman ilmu pengetahuan, kewibawaan institusi, ketenangan, dan keandalan pengawasan.</div>
                            </div>
                        </div>
                        <div class="misi-card">
                            <div class="misi-num" style="background:#d97706;">D</div>
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Warna Kuning Emas &amp; Putih</div>
                                <div style="font-size:13px;color:#475569;">Melambangkan keluhuran pengabdian, integritas moral yang bersih (WBK/WBBM), dan energi yang bermanfaat.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 5: PROGRAM PRIORITAS (PAGE 11) -->
            <div class="tab-pane {{ $tab === 'program-prioritas' ? 'active' : '' }}" id="pane-program-prioritas">
                <div class="content-card">
                    <h2>Program Prioritas Strategis BAPETEN</h2>
                    <p>Program strategis BAPETEN disusun untuk mendukung Rencana Pembangunan Jangka Menengah Nasional (RPJMN) dan kesiapan infrastruktur pengawasan nuklir masa depan:</p>
                    <div class="misi-list" style="margin-top:20px;">
                        <div class="misi-card">
                            <div class="misi-num">01</div>
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Kesiapan Pengawasan PLTN Pertama Indonesia</div>
                                <div style="font-size:13px;color:#475569;">Penyempurnaan regulasi tapak, desain, dan konstruksi Pembangkit Listrik Tenaga Nuklir (PLTN) termasuk Small Modular Reactor (SMR).</div>
                            </div>
                        </div>
                        <div class="misi-card">
                            <div class="misi-num">02</div>
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Modernisasi Sistem Perizinan Terintegrasi B@LIS 2.5</div>
                                <div style="font-size:13px;color:#475569;">Integrasi penuh perizinan berbasis risiko dengan sistem OSS Kementerian Investasi/BKPM untuk kemudahan berusaha yang tetap menjamin keselamatan.</div>
                            </div>
                        </div>
                        <div class="misi-card">
                            <div class="misi-num">03</div>
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Jaringan Deteksi Radiasi Nasional (RPM &amp; I-CoNSEP)</div>
                                <div style="font-size:13px;color:#475569;">Pemasangan dan pemeliharaan Radiation Portal Monitor di pelabuhan utama serta pemantauan radiasi lingkungan secara waktu nyata (real-time).</div>
                            </div>
                        </div>
                        <div class="misi-card">
                            <div class="misi-num">04</div>
                            <div>
                                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Pengawasan Fasilitas Radioterapi &amp; Kedokteran Nuklir</div>
                                <div style="font-size:13px;color:#475569;">Percepatan evaluasi keselamatan untuk mendukung pemerataan layanan rumah sakit rujukan kanker di seluruh provinsi Indonesia.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ─── MODAL PROFIL PEJABAT (PAGE 8 PDF) ───────────────────────────── -->
    <div class="pejabat-modal-backdrop" id="pejabatModal" onclick="if(event.target===this) closePejabatModal()">
        <div class="pejabat-modal">
            <div class="pm-header">
                <div>
                    <div style="font-size:11px;color:#fcd34d;font-weight:800;letter-spacing:0.5px;">PROFIL PEJABAT &amp; UNIT KERJA</div>
                    <h3 id="pmRole" style="font-size:18px;font-weight:800;">Jabatan</h3>
                </div>
                <button type="button" onclick="closePejabatModal()" style="background:none;border:none;color:#fff;font-size:22px;cursor:pointer;">&times;</button>
            </div>
            <div class="pm-body">
                <div style="display:flex;align-items:center;gap:16px;margin-bottom:18px;">
                    <div style="width:64px;height:64px;border-radius:50%;background:#eff6ff;color:#0b3d6b;display:flex;align-items:center;justify-content:center;font-size:28px;border:2px solid #bfdbfe;">
                        <i class="fa fa-user"></i>
                    </div>
                    <div>
                        <div id="pmName" style="font-size:17px;font-weight:800;color:#0f172a;">Nama Pejabat</div>
                        <div id="pmRank" style="font-size:13px;color:#64748b;font-weight:600;">Pangkat / Golongan</div>
                    </div>
                </div>
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:16px;">
                    <div style="font-size:12px;font-weight:800;color:#0b3d6b;margin-bottom:6px;text-transform:uppercase;">Tugas &amp; Tanggung Jawab Unit</div>
                    <p id="pmDesc" style="font-size:13.5px;color:#334155;line-height:1.6;"></p>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function switchProfilTab(tabName, btn) {
        document.querySelectorAll('.ptab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        const target = document.getElementById('pane-' + tabName);
        if (target) target.classList.add('active');
    }

    function switchSubTab(subName, btn) {
        document.querySelectorAll('.subnav-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.sub-pane').forEach(p => p.classList.remove('active'));
        const target = document.getElementById('sub-' + subName);
        if (target) target.classList.add('active');
    }

    function toggleOrgView(mode, btn) {
        document.querySelectorAll('.org-mode-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('org-view-visual').style.display = mode === 'visual' ? 'block' : 'none';
        document.getElementById('org-view-list').style.display = mode === 'list' ? 'block' : 'none';
    }

    function openPejabatModal(role, name, rank, desc) {
        document.getElementById('pmRole').innerText = role;
        document.getElementById('pmName').innerText = name;
        document.getElementById('pmRank').innerText = rank;
        document.getElementById('pmDesc').innerText = desc;
        document.getElementById('pejabatModal').classList.add('open');
    }

    function closePejabatModal() {
        document.getElementById('pejabatModal').classList.remove('open');
    }

    function filterUnitList() {
        const q = (document.getElementById('unitSearchInput')?.value || '').toLowerCase();
        document.querySelectorAll('.unit-searchable').forEach(el => {
            el.style.display = el.innerText.toLowerCase().includes(q) ? 'flex' : 'none';
        });
    }
</script>
@endpush

