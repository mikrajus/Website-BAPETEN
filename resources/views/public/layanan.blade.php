@extends('layouts.public')

@section('title', 'Layanan Publik — BAPETEN')

@push('styles')
<style>
    .layanan-hero {
        background: linear-gradient(135deg, #0b3d6b 0%, #072849 100%);
        color: #ffffff;
        padding: 42px 0 38px;
        border-bottom: 4px solid #f59e0b;
    }
    .layanan-badge {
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
    .layanan-hero h1 {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 10px;
        line-height: 1.25;
    }
    .layanan-hero p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.85);
        max-width: 780px;
        line-height: 1.65;
    }

    .layanan-tabs-bar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .layanan-tabs-nav {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding: 12px 0;
    }
    .ltab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #475569;
        background: transparent;
        border: 1px solid transparent;
        cursor: pointer;
        white-space: nowrap;
        font-family: inherit;
        transition: all 0.18s;
    }
    .ltab-btn:hover {
        background: #f1f5f9;
        color: var(--bapeten-navy);
    }
    .ltab-btn.active {
        background: var(--bapeten-navy);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(11, 61, 107, 0.2);
    }

    .layanan-body {
        padding: 36px 0 44px;
        background: #f8fafc;
        min-height: 540px;
    }
    .l-pane { display: none; }
    .l-pane.active { display: block; }

    .layanan-layout {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 26px;
        align-items: start;
    }
    .l-side-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px;
    }
    .l-side-btn {
        width: 100%;
        text-align: left;
        padding: 12px 15px;
        border-radius: 8px;
        border: none;
        background: transparent;
        font-size: 13.5px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-family: inherit;
        margin-bottom: 4px;
    }
    .l-side-btn.active {
        background: #eff6ff;
        color: var(--bapeten-navy);
        border-left: 4px solid var(--bapeten-navy);
    }

    .l-main-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 30px 32px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .l-main-card h2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
    }
    .l-main-card p {
        font-size: 14px;
        color: #475569;
        line-height: 1.72;
        margin-bottom: 18px;
    }

    /* Data Izin Berdasarkan Provinsi Box (Page 12 PDF) */
    .prov-stats-box {
        margin-top: 24px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px;
    }
    .prov-stats-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .prov-stats-header h3 {
        font-size: 15px;
        font-weight: 800;
        color: var(--bapeten-navy);
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .prov-bar-row {
        margin-bottom: 12px;
    }
    .prov-bar-label {
        display: flex;
        justify-content: space-between;
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 4px;
    }
    .prov-bar-track {
        height: 10px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }
    .prov-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #0b3d6b 0%, #2563eb 100%);
        border-radius: 99px;
    }

    .balis-cta-banner {
        margin-top: 24px;
        background: linear-gradient(135deg, #0b3d6b 0%, #1e40af 100%);
        color: #ffffff;
        padding: 20px 24px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .btn-balis {
        background: #f59e0b;
        color: #0f172a;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .feature-cards-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-top: 16px;
    }
    .f-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
    }
    .f-card h4 {
        font-size: 15px;
        font-weight: 800;
        color: #0b3d6b;
        margin-bottom: 6px;
    }
    .f-card p {
        font-size: 13px;
        color: #475569;
        margin-bottom: 0;
    }

    @media (max-width: 900px) {
        .layanan-layout { grid-template-columns: 1fr; }
        .feature-cards-2col { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

    <!-- ─── HERO BANNER ─────────────────────────────────────────────────── -->
    <section class="layanan-hero">
        <div class="container">
            <span class="layanan-badge">LAYANAN PUBLIK</span>
            <h1>Pelayanan Publik &amp; Pengawasan Ketenaganukliran</h1>
            <p>
                Akses terpadu layanan perizinan daring (B@LIS 2.5), inspeksi keselamatan, penunjukan lembaga uji, serta sertifikasi kompetensi personel radiasi dan instalasi nuklir.
            </p>
        </div>
    </section>

    <!-- ─── HORIZONTAL TABS ─────────────────────────────────────────────── -->
    <div class="layanan-tabs-bar">
        <div class="container">
            <div class="layanan-tabs-nav">
                <button type="button" class="ltab-btn {{ $tab === 'perizinan' ? 'active' : '' }}" onclick="switchLayananTab('perizinan', this)">
                    <i class="fa fa-file-text-o"></i> Perizinan
                </button>
                <button type="button" class="ltab-btn {{ $tab === 'inspeksi' ? 'active' : '' }}" onclick="switchLayananTab('inspeksi', this)">
                    <i class="fa fa-search"></i> Inspeksi
                </button>
                <button type="button" class="ltab-btn {{ $tab === 'penunjukan' ? 'active' : '' }}" onclick="switchLayananTab('penunjukan', this)">
                    <i class="fa fa-check-square-o"></i> Penunjukan Sertifikasi
                </button>
                <button type="button" class="ltab-btn {{ $tab === 'pekerja-radiasi' ? 'active' : '' }}" onclick="switchLayananTab('pekerja-radiasi', this)">
                    <i class="fa fa-id-badge"></i> Pekerja Radiasi
                </button>
                <button type="button" class="ltab-btn {{ $tab === 'petugas-ibn' ? 'active' : '' }}" onclick="switchLayananTab('petugas-ibn', this)">
                    <i class="fa fa-cogs"></i> Petugas IBN
                </button>
                <button type="button" class="ltab-btn {{ $tab === 'sertifikasi' ? 'active' : '' }}" onclick="switchLayananTab('sertifikasi', this)">
                    <i class="fa fa-certificate"></i> Sertifikasi
                </button>
            </div>
        </div>
    </div>

    <!-- ─── BODY CONTENT ────────────────────────────────────────────────── -->
    <section class="layanan-body">
        <div class="container">

            <!-- 1. TAB PERIZINAN (PAGES 12-13) -->
            <div class="l-pane {{ $tab === 'perizinan' ? 'active' : '' }}" id="lpane-perizinan">
                <div class="layanan-layout">
                    <div class="l-side-card">
                        <button type="button" class="l-side-btn {{ $sub !== 'ibn' ? 'active' : '' }}" onclick="switchPerizinanSub('frzr', this)">
                            <span>FRZR (Radiasi &amp; Medik)</span> <i class="fa fa-angle-right"></i>
                        </button>
                        <button type="button" class="l-side-btn {{ $sub === 'ibn' ? 'active' : '' }}" onclick="switchPerizinanSub('ibn', this)">
                            <span>IBN (Instalasi Nuklir)</span> <i class="fa fa-angle-right"></i>
                        </button>
                    </div>

                    <div class="l-main-card">
                        <!-- Sub FRZR -->
                        <div id="perizinan-sub-frzr" style="display: {{ $sub !== 'ibn' ? 'block' : 'none' }};">
                            <h2>Perizinan Fasilitas Radiasi dan Zat Radioaktif (FRZR)</h2>
                            <p>
                                Setiap orang atau badan yang akan memanfaatkan sumber radiasi pengion untuk keperluan <strong>Kesehatan</strong> (Radiodiagnostik, Intervensional, Radioterapi, Kedokteran Nuklir) maupun <strong>Industri dan Penelitian</strong> (Radiografi Industri, Gauging, Well Logging, Iradiator) wajib memiliki izin pemanfaatan dari BAPETEN melalui sistem B@LIS 2.5 yang terintegrasi dengan OSS Berbasis Risiko.
                            </p>

                            <div class="feature-cards-2col">
                                <div class="f-card">
                                    <h4><i class="fa fa-stethoscope"></i> Bidang Kesehatan (Medik)</h4>
                                    <p>Izin pesawat sinar-X radiologi diagnostik/intervensional, CT-Scan, Mammografi, Fluoroskopi, LINAC Radioterapi, dan Brakiterapi.</p>
                                </div>
                                <div class="f-card">
                                    <h4><i class="fa fa-industry"></i> Bidang Industri &amp; Penelitian</h4>
                                    <p>Izin Uji Tak Rusak (NDT), pengukur ketebalan/densitas (Gauging), pengangkutan zat radioaktif, serta ekspor-impor sumber radiasi.</p>
                                </div>
                            </div>

                            <!-- DATA IZIN BERDASARKAN PROVINSI (PAGE 12 PDF) -->
                            <div class="prov-stats-box">
                                <div class="prov-stats-header">
                                    <h3><i class="fa fa-bar-chart"></i> DATA IZIN BERDASARKAN PROVINSI (AKTIF)</h3>
                                    <span style="font-size:12px;font-weight:700;color:#15803d;background:#dcfce7;padding:4px 10px;border-radius:99px;">Total Nasional: 18.420 Izin Aktif</span>
                                </div>
                                <div class="prov-bar-row">
                                    <div class="prov-bar-label"><span>DKI Jakarta</span><span>3.845 Izin (20.8%)</span></div>
                                    <div class="prov-bar-track"><div class="prov-bar-fill" style="width:88%;"></div></div>
                                </div>
                                <div class="prov-bar-row">
                                    <div class="prov-bar-label"><span>Jawa Barat</span><span>3.120 Izin (16.9%)</span></div>
                                    <div class="prov-bar-track"><div class="prov-bar-fill" style="width:74%;"></div></div>
                                </div>
                                <div class="prov-bar-row">
                                    <div class="prov-bar-label"><span>Jawa Timur</span><span>2.690 Izin (14.6%)</span></div>
                                    <div class="prov-bar-track"><div class="prov-bar-fill" style="width:64%;"></div></div>
                                </div>
                                <div class="prov-bar-row">
                                    <div class="prov-bar-label"><span>Jawa Tengah</span><span>2.115 Izin (11.5%)</span></div>
                                    <div class="prov-bar-track"><div class="prov-bar-fill" style="width:52%;"></div></div>
                                </div>
                                <div class="prov-bar-row" style="margin-bottom:0;">
                                    <div class="prov-bar-label"><span>Banten, Sumatera Utara &amp; Provinsi Lainnya</span><span>6.650 Izin (36.2%)</span></div>
                                    <div class="prov-bar-track"><div class="prov-bar-fill" style="width:94%;"></div></div>
                                </div>
                            </div>
                        </div>

                        <!-- Sub IBN -->
                        <div id="perizinan-sub-ibn" style="display: {{ $sub === 'ibn' ? 'block' : 'none' }};">
                            <h2>Perizinan Instalasi dan Bahan Nuklir (IBN)</h2>
                            <p>
                                Pengawasan perizinan terhadap pembangunan dan pengoperasian Reaktor Nuklir (Reaktor Daya / PLTN dan Reaktor Nondaya / Riset) serta Instalasi Nuklir Nonreaktor (fasilitas fabrikasi bahan bakar nuklir, produksi radioisotop, dan penyimpanan bahan nuklir).
                            </p>
                            <div class="feature-cards-2col">
                                <div class="f-card">
                                    <h4><i class="fa fa-map-marker"></i> Tahapan Izin Reaktor Nuklir</h4>
                                    <p>Meliputi Persetujuan Tapak, Izin Konstruksi, Izin Komisioning, Izin Operasi, hingga Izin Dekomisioning (Penonaktifan).</p>
                                </div>
                                <div class="f-card">
                                    <h4><i class="fa fa-cubes"></i> Perizinan Bahan Nuklir</h4>
                                    <p>Pengawasan pemanfaatan bahan galian nuklir, bahan bakar nuklir (Uranium/Thorium), dan persetujuan pengangkutan bahan nuklir.</p>
                                </div>
                            </div>
                        </div>

                        <div class="balis-cta-banner">
                            <div>
                                <div style="font-size:16px;font-weight:800;">Portal Perizinan Daring B@LIS 2.5</div>
                                <div style="font-size:12.5px;opacity:0.9;">Ajukan permohonan izin baru, perpanjangan, atau pantau status evaluasi dokumen secara daring.</div>
                            </div>
                            <a href="https://balis.bapeten.go.id" target="_blank" rel="noopener" class="btn-balis">
                                Buka Portal B@LIS <i class="fa fa-external-link"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. TAB INSPEKSI (PAGE 14) -->
            <div class="l-pane {{ $tab === 'inspeksi' ? 'active' : '' }}" id="lpane-inspeksi">
                <div class="l-main-card">
                    <h2>Inspeksi Keselamatan &amp; Keamanan Ketenaganukliran</h2>
                    <p>
                        Inspeksi dilaksanakan oleh Inspektur Keselamatan Nuklir BAPETEN secara berkala maupun sewaktu-waktu (inspeksi mendadak/verifikasi) untuk memastikan pemenuhan syarat perizinan, keandalan proteksi radiasi, dan akuntansi bahan nuklir (Safeguards).
                    </p>
                    <div class="feature-cards-2col">
                        <div class="f-card">
                            <h4>Inspeksi FRZR (Medik &amp; Industri)</h4>
                            <p>Pemeriksaan dosis paparan radiasi ruang penyinaran, ketersediaan alat ukur radiasi (Surveimeter) terkalibrasi, pemantauan dosis pekerja (TLD/OSL), dan keamanan sumber radioaktif.</p>
                        </div>
                        <div class="f-card">
                            <h4>Inspeksi IBN &amp; Safeguards</h4>
                            <p>Inspeksi keselamatan reaktor riset (Serpong, Bandung, Yogyakarta), fasilitas pengolahan limbah radioaktif, serta verifikasi protokol tambahan bersama IAEA.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. TAB PENUNJUKAN SERTIFIKASI (PAGE 15) -->
            <div class="l-pane {{ $tab === 'penunjukan' ? 'active' : '' }}" id="lpane-penunjukan">
                <div class="l-main-card">
                    <h2>Penunjukan Lembaga Uji &amp; Lembaga Pelatihan</h2>
                    <p>
                        BAPETEN memberikan penunjukan resmi kepada lembaga independen yang memenuhi standar kompetensi untuk menyelenggarakan pengujian keselamatan radiasi dan pelatihan SDM ketenaganukliran:
                    </p>
                    <div class="feature-cards-2col">
                        <div class="f-card">
                            <h4>Lembaga Uji Kesesuaian (LUK)</h4>
                            <p>Lembaga yang ditunjuk untuk menguji kesesuaian pesawat sinar-X radiologi diagnostik dan intervensional agar menghasilkan citra diagnostik optimal dengan dosis aman.</p>
                        </div>
                        <div class="f-card">
                            <h4>Laboratorium Dosimetri &amp; Kalibrasi</h4>
                            <p>Lembaga evaluasi dosis eksterna pekerja radiasi (TLD/OSL) dan kalibrasi alat ukur radiasi serta keluaran sumber radioterapi.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. TAB PEKERJA RADIASI (PAGE 15) -->
            <div class="l-pane {{ $tab === 'pekerja-radiasi' ? 'active' : '' }}" id="lpane-pekerja-radiasi">
                <div class="l-main-card">
                    <h2>Sertifikasi Kompetensi Pekerja Radiasi (PPR)</h2>
                    <p>
                        Layanan ujian lisensi dan penerbitan Surat Izin Bekerja (SIB) bagi <strong>Petugas Proteksi Radiasi (PPR)</strong> bidang Medik (Tingkat 1 &amp; 2), PPR Industri (Tingkat 1, 2, &amp; 3), Ahli Rangkaian Radiografi (ARR), serta Operator Radiografi Industri (OR).
                    </p>
                    <div class="feature-cards-2col">
                        <div class="f-card">
                            <h4>PPR Bidang Kesehatan (Medik)</h4>
                            <p>Wajib dimiliki oleh fasilitas Radioterapi, Kedokteran Nuklir, dan Radiologi Diagnostik/Intervensional untuk mengawasi program proteksi dan keselamatan radiasi di Rumah Sakit.</p>
                        </div>
                        <div class="f-card">
                            <h4>PPR &amp; Pekerja Radiasi Industri</h4>
                            <p>Sertifikasi personel untuk kegiatan Uji Tak Rusak (NDT), Well Logging, Gauging, dan fasilitas iradiator kategori I–IV.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. TAB PETUGAS IBN (PAGE 16) -->
            <div class="l-pane {{ $tab === 'petugas-ibn' ? 'active' : '' }}" id="lpane-petugas-ibn">
                <div class="l-main-card">
                    <h2>Sertifikasi Petugas Instalasi dan Bahan Nuklir (IBN)</h2>
                    <p>
                        Pengujian kompetensi teknis dan keselamatan bagi personel yang mengoperasikan serta memelihara reaktor nuklir dan fasilitas bahan nuklir guna menjamin budaya keselamatan tingkat tinggi.
                    </p>
                    <div class="feature-cards-2col">
                        <div class="f-card">
                            <h4>Operator &amp; Supervisor Reaktor</h4>
                            <p>Ujian tulis, ujian lisan, dan ujian praktik ruang kendali utama (Main Control Room) bagi calon Operator Reaktor (OR) dan Supervisor Reaktor (SR).</p>
                        </div>
                        <div class="f-card">
                            <h4>Petugas Proteksi &amp; Perawatan IBN</h4>
                            <p>Sertifikasi bagi Petugas Proteksi Radiasi Instalasi Nuklir, Petugas Dosimetri, dan Teknisi Perawatan Mekanik/Instrumen Reaktor.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 6. TAB SERTIFIKASI PERALATAN & ZAT (PAGE 16) -->
            <div class="l-pane {{ $tab === 'sertifikasi' ? 'active' : '' }}" id="lpane-sertifikasi">
                <div class="l-main-card">
                    <h2>Sertifikasi Zat Radioaktif, Bungkusan &amp; Peralatan Radiasi</h2>
                    <p>
                        Penerbitan sertifikat standar mutu dan keselamatan terhadap zat radioaktif terbungkus, bungkusan pengangkut zat radioaktif (Tipe A dan Tipe B), serta peralatan pembangkit radiasi pengion sebelum diedarkan atau digunakan di Indonesia.
                    </p>
                </div>
            </div>

        </div>
    </section>

@endsection

@push('scripts')
<script>
    function switchLayananTab(tabName, btn) {
        document.querySelectorAll('.ltab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.l-pane').forEach(p => p.classList.remove('active'));
        const target = document.getElementById('lpane-' + tabName);
        if (target) target.classList.add('active');
    }

    function switchPerizinanSub(subName, btn) {
        document.querySelectorAll('.l-side-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('perizinan-sub-frzr').style.display = subName === 'frzr' ? 'block' : 'none';
        document.getElementById('perizinan-sub-ibn').style.display = subName === 'ibn' ? 'block' : 'none';
    }
</script>
@endpush

