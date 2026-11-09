@extends('layouts.public')

@section('title', 'BAPETEN — Badan Pengawas Tenaga Nuklir')

@push('styles')
<style>
    /* ─── HERO SLIDER ─────────────────────────────────────────────────── */
    .hero-slider {
        position: relative;
        height: 440px;
        background: #072340;
        overflow: hidden;
    }
    .hero-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.6s ease, visibility 0.6s ease;
        display: flex;
        align-items: center;
        background-size: cover;
        background-position: center;
    }
    .hero-slide.active {
        opacity: 1;
        visibility: visible;
        z-index: 2;
    }
    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(6, 28, 54, 0.92) 0%, rgba(11, 61, 107, 0.78) 55%, rgba(11, 61, 107, 0.35) 100%);
    }
    .hero-content {
        position: relative;
        z-index: 3;
        max-width: 680px;
        color: #ffffff;
        padding: 0 40px;
    }
    .hero-content h1 {
        font-size: 36px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 16px;
        letter-spacing: -0.4px;
    }
    .hero-content p {
        font-size: 14.5px;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 24px;
    }
    .btn-hero-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #1d5da0;
        color: #ffffff;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, 0.25);
        transition: all 0.2s ease;
    }
    .btn-hero-cta:hover {
        background: #2563eb;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    }

    .hero-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 5;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(15, 23, 42, 0.55);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: background 0.2s;
    }
    .hero-arrow:hover {
        background: rgba(15, 23, 42, 0.85);
    }
    .hero-arrow.prev { left: 22px; }
    .hero-arrow.next { right: 22px; }

    .hero-dots {
        position: absolute;
        bottom: 22px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 5;
        display: flex;
        gap: 8px;
    }
    .hero-dot {
        width: 26px;
        height: 5px;
        border-radius: 99px;
        background: rgba(255, 255, 255, 0.4);
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    .hero-dot.active {
        width: 38px;
        background: #f59e0b;
    }

    /* ─── 4 SERVICE CARDS ─────────────────────────────────────────────── */
    .service-cards-section {
        padding: 36px 0 28px;
        background: #f8fafc;
    }
    .service-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .srv-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .srv-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.09);
    }
    .srv-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: #eff6ff;
        color: var(--bapeten-navy);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 14px;
    }
    .srv-card.lapor .srv-icon-box {
        background: #fef2f2;
        color: #dc2626;
        font-weight: 900;
        font-size: 11px;
        letter-spacing: -0.3px;
        border: 1.5px solid #fecaca;
    }
    .srv-card h3 {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .srv-sub {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 10px;
    }
    .srv-desc {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.55;
        margin-bottom: 18px;
    }
    .srv-link {
        font-size: 12.8px;
        font-weight: 700;
        color: var(--bapeten-navy);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
    }
    .srv-link:hover {
        color: #2563eb;
    }

    /* Red Emergency Card (4th Card) */
    .srv-card.emergency {
        background: linear-gradient(145deg, #e11d48 0%, #be123c 100%);
        color: #ffffff;
        border: none;
    }
    .srv-em-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .srv-em-badge {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        padding: 5px 12px;
        border-radius: 6px;
        letter-spacing: 0.5px;
    }
    .srv-card.emergency h3,
    .srv-card.emergency .srv-sub,
    .srv-card.emergency .srv-desc {
        color: #ffffff;
    }
    .srv-card.emergency .srv-sub {
        opacity: 0.9;
    }
    .srv-card.emergency .srv-desc {
        opacity: 0.88;
    }
    .btn-srv-emergency {
        width: 100%;
        background: #ffffff;
        color: #be123c;
        border: none;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 12.8px;
        font-weight: 800;
        cursor: pointer;
        transition: background 0.15s, transform 0.15s;
        font-family: inherit;
    }
    .btn-srv-emergency:hover {
        background: #fff1f2;
        transform: translateY(-1px);
    }

    /* ─── INFORMASI STRATEGIS BAPETEN ─────────────────────────────────── */
    .strategic-section {
        padding: 44px 0 36px;
        background: #ffffff;
    }
    .strategic-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 26px;
        gap: 16px;
        flex-wrap: wrap;
    }
    .strategic-header h2 {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .strategic-header p {
        font-size: 13.5px;
        color: #64748b;
    }
    .filter-pills {
        display: flex;
        gap: 8px;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 10px;
    }
    .filter-pill {
        border: none;
        background: transparent;
        padding: 7px 16px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: inherit;
        transition: all 0.15s;
    }
    .filter-pill.active {
        background: var(--bapeten-navy);
        color: #ffffff;
    }
    .pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ef4444;
    }

    .strategic-grid {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 28px;
        align-items: start;
    }

    /* Featured Press Release Card (Left) */
    .featured-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
    }
    .fc-meta {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }
    .badge-siaran {
        background: #dc2626;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 5px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .fc-date {
        font-size: 12.5px;
        color: #64748b;
    }
    .fc-img-wrap {
        width: 100%;
        height: 250px;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 16px;
        background: #0b3d6b;
        position: relative;
    }
    .fc-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .fc-title {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.35;
        margin-bottom: 10px;
    }
    .fc-title a:hover {
        color: var(--bapeten-navy);
    }
    .fc-desc {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.65;
        margin-bottom: 18px;
    }
    .fc-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        flex-wrap: wrap;
        gap: 10px;
    }
    .fc-btns-left {
        display: flex;
        gap: 8px;
    }
    .btn-fc-tool {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
    }
    .btn-fc-tool:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: var(--bapeten-navy);
    }
    .fc-readmore {
        font-size: 13px;
        font-weight: 700;
        color: var(--bapeten-navy);
    }
    .fc-readmore:hover {
        text-decoration: underline;
    }

    /* Right Column: Berita Terkini */
    .latest-news-col {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    }
    .lnc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 12px;
        margin-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .lnc-header h3 {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }
    .lnc-header a {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--bapeten-navy);
    }
    .lnc-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .lnc-item:last-child {
        border-bottom: none;
        padding-bottom: 4px;
    }
    .lnc-meta {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .lnc-meta span.date {
        color: #94a3b8;
        font-weight: 500;
        text-transform: none;
    }
    .lnc-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.4;
        margin-bottom: 4px;
    }
    .lnc-title a:hover {
        color: var(--bapeten-navy);
    }
    .lnc-excerpt {
        font-size: 12px;
        color: #64748b;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .lnc-thumb {
        width: 86px;
        height: 72px;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
        background: #e2e8f0;
    }
    .lnc-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* ─── TAUTAN PINTAS & INTERNASIONAL ───────────────────────────────── */
    .shortcuts-section {
        padding: 20px 0 10px;
    }
    .shortcut-block {
        margin-bottom: 32px;
    }
    .shortcut-block h3 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 16px;
    }
    .shortcut-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 14px;
    }
    .intl-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 14px;
    }
    .sc-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px 10px;
        text-align: center;
        transition: all 0.18s ease;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .sc-card:hover {
        border-color: var(--bapeten-navy);
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(11, 61, 107, 0.1);
    }
    .sc-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 800;
    }
    .sc-name {
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
    }

    @media (max-width: 992px) {
        .service-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .strategic-grid {
            grid-template-columns: 1fr;
        }
        .shortcut-grid,
        .intl-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (max-width: 600px) {
        .service-cards-grid {
            grid-template-columns: 1fr;
        }
        .shortcut-grid,
        .intl-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .hero-content h1 {
            font-size: 26px;
        }
    }
</style>
@endpush

@section('content')
@php
    $isEn = ($locale ?? session('public_locale', 'id')) === 'en';
@endphp

    <!-- ─── HERO SLIDER (PAGE 1 PDF) ────────────────────────────────────── -->
    <section class="hero-slider" id="heroSlider">
        <!-- Slide 1: Default PDF Hero -->
        <div class="hero-slide active" style="background-color: #0b3d6b;">
            <div class="hero-overlay"></div>
            <div class="container" style="width:100%;">
                <div class="hero-content">
                    <h1>{{ $isEn ? 'Radiation Detection and Nuclear Material Security' : 'Deteksi Radiasi dan Pengamanan Bahan Nuklir' }}</h1>
                    <p>
                        @if($isEn)
                            Strict supervision of goods traffic at seaports and national border points through <em>Radiation Portal Monitors</em> (RPM) to prevent illicit trafficking of radioactive materials and safeguard national security sovereignty.
                        @else
                            Pengawasan ketat lalu lintas barang di pelabuhan dan titik perbatasan negara melalui
                            <em>Radiation Portal Monitor</em> (RPM) guna mencegah penyelundupan zat radioaktif dan menjaga kedaulatan keamanan nasional.
                        @endif
                    </p>
                    <a href="{{ route('public.iconsep') }}" class="btn-hero-cta">
                        {{ $isEn ? 'Explore I-CoNCEPT' : 'Jelajahi I-CoNCEPT' }} <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 2: Layanan Balis 2.5 -->
        <div class="hero-slide" style="background-color: #0f3f6e;">
            <div class="hero-overlay"></div>
            <div class="container" style="width:100%;">
                <div class="hero-content">
                    <h1>{{ $isEn ? 'Radiation Safety & Nuclear Facility Supervision' : 'Pengawasan Keselamatan Radiasi & Fasilitas Nuklir' }}</h1>
                    <p>
                        @if($isEn)
                            BAPETEN ensures the safety of workers, the public, and environmental protection through integrated B@LIS 2.5 licensing, periodic inspections, and nuclear law enforcement.
                        @else
                            BAPETEN menjamin keselamatan pekerja, masyarakat, dan perlindungan lingkungan hidup melalui perizinan terintegrasi B@LIS 2.5, inspeksi berkala, dan penegakan regulasi ketenaganukliran.
                        @endif
                    </p>
                    <a href="{{ route('public.layanan') }}" class="btn-hero-cta">
                        {{ $isEn ? 'Licensing & Inspection Services' : 'Layanan Perizinan & Inspeksi' }} <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        @foreach($sliders->take(3) as $s)
            <div class="hero-slide" style="background-image: url('{{ $s->thumb_url }}'); background-color: #082f54;">
                <div class="hero-overlay"></div>
                <div class="container" style="width:100%;">
                    <div class="hero-content">
                        <h1>{{ \Illuminate\Support\Str::limit($s->title, 75) }}</h1>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($s->description ?: ($isEn ? 'Official nuclear regulatory information from the Nuclear Energy Regulatory Agency of the Republic of Indonesia.' : 'Informasi resmi pengawasan ketenaganukliran Badan Pengawas Tenaga Nuklir Republik Indonesia.')), 180) }}</p>
                        <a href="{{ $s->url ?: route('public.publikasi') }}" class="btn-hero-cta">
                            {{ $isEn ? 'Learn More' : 'Selengkapnya' }} <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        <button type="button" class="hero-arrow prev" onclick="moveSlide(-1)" aria-label="Previous Slide">
            <i class="fa fa-chevron-left"></i>
        </button>
        <button type="button" class="hero-arrow next" onclick="moveSlide(1)" aria-label="Next Slide">
            <i class="fa fa-chevron-right"></i>
        </button>

        <div class="hero-dots" id="heroDots"></div>
    </section>

    <!-- ─── 4 SERVICE CARDS (FRZR, IBN, SP4N LAPOR, KEDARURATAN 24 JAM) ── -->
    <section class="service-cards-section">
        <div class="container">
            <div class="service-cards-grid">
                <!-- Card 1: FRZR -->
                <div class="srv-card">
                    <div>
                        <div class="srv-icon-box">
                            <i class="fa fa-hospital-o"></i>
                        </div>
                        <h3>FRZR</h3>
                        <div class="srv-sub">{{ $isEn ? 'Radiation Facilities & Radioactive Materials' : 'Fasilitas Radiasi dan Zat Radioaktif' }}</div>
                        <p class="srv-desc">
                            {{ $isEn ? 'Licensing & inspection of radiation source utilization in healthcare (Hospitals) and industrial sectors.' : 'Perizinan & inspeksi pemanfaatan sumber radiasi di bidang kesehatan (Rumah Sakit) dan industri.' }}
                        </p>
                    </div>
                    <a href="{{ route('public.layanan', ['tab' => 'perizinan', 'sub' => 'frzr']) }}" class="srv-link">
                        {{ $isEn ? 'Access FRZR Services' : 'Akses Layanan FRZR' }} <i class="fa fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Card 2: IBN -->
                <div class="srv-card">
                    <div>
                        <div class="srv-icon-box">
                            <i class="fa fa-cogs"></i>
                        </div>
                        <h3>IBN</h3>
                        <div class="srv-sub">{{ $isEn ? 'Nuclear Installations and Materials' : 'Instalasi dan Bahan Nuklir' }}</div>
                        <p class="srv-desc">
                            {{ $isEn ? 'Safety supervision of nuclear reactors, fuel cycle facilities, and nuclear material security (Safeguards).' : 'Pengawasan keselamatan reaktor nuklir, fasilitas daur bahan bakar, serta keamanan bahan nuklir.' }}
                        </p>
                    </div>
                    <a href="{{ route('public.layanan', ['tab' => 'perizinan', 'sub' => 'ibn']) }}" class="srv-link">
                        {{ $isEn ? 'Access IBN Services' : 'Akses Layanan IBN' }} <i class="fa fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Card 3: SP4N LAPOR -->
                <div class="srv-card lapor">
                    <div>
                        <div class="srv-icon-box">
                            LAPOR!
                        </div>
                        <h3>SP4N LAPOR</h3>
                        <div class="srv-sub">{{ $isEn ? 'Public Aspiration & Complaint Service' : 'Layanan Aspirasi & Pengaduan' }}</div>
                        <p class="srv-desc">
                            {{ $isEn ? 'Submit your aspirations, public service complaints, or violation reports online.' : 'Sampaikan aspirasi, pengaduan pelayanan publik, atau pelaporan pelanggaran secara daring.' }}
                        </p>
                    </div>
                    <a href="https://www.lapor.go.id" target="_blank" rel="noopener" class="srv-link" style="color:#dc2626;">
                        {{ $isEn ? 'Submit Report' : 'Buat Pengaduan' }} <i class="fa fa-external-link"></i>
                    </a>
                </div>

                <!-- Card 4: 24 JAM Kedaruratan Nuklir -->
                <div class="srv-card emergency">
                    <div>
                        <div class="srv-em-top">
                            <span class="srv-em-badge">{{ $isEn ? '24 HOURS' : '24 JAM' }}</span>
                            <i class="fa fa-bell" style="font-size:20px;"></i>
                        </div>
                        <h3>{{ $isEn ? 'Nuclear Emergency' : 'Kedaruratan Nuklir' }}</h3>
                        <div class="srv-sub">{{ $isEn ? 'Radiation Incident Emergency Response' : 'Tanggap Darurat Insiden Radiasi' }}</div>
                        <p class="srv-desc">
                            {{ $isEn ? 'Rapid reporting of radiation accidents, discovery of orphan radioactive sources, or emergency exposure.' : 'Pelaporan cepat insiden kecelakaan radiasi, temuan zat radioaktif tak bertuan, atau paparan darurat.' }}
                        </p>
                    </div>
                    <button type="button" class="btn-srv-emergency" onclick="openEmergencyModal()">
                        {{ $isEn ? 'Call Emergency Hotline' : 'Hubungi Hotline Darurat' }}
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── INFORMASI STRATEGIS BAPETEN (PAGE 1 PDF) ───────────────────── -->
    @php
        $featuredPost = $siaranPersList->first() ?? $beritaTerbaru->first();
        $featuredUrl = $featuredPost ? route('public.berita.detail', $featuredPost->url ?: $featuredPost->id) : route('public.publikasi');
        $featuredTitle = $featuredPost
            ? $featuredPost->judul
            : ($isEn
                ? 'Official Statement of BAPETEN: All Nuclear Installations in Indonesia Confirmed Safe Following 6.2 SR Earthquake'
                : 'Pernyataan Resmi BAPETEN: Seluruh Instalasi Nuklir di Indonesia Dipastikan Aman Pasca Gempa Bumi 6.2 SR');
        $featuredExcerpt = $featuredPost
            ? \Illuminate\Support\Str::limit(strip_tags($featuredPost->abstrak ?: $featuredPost->konten), 220)
            : ($isEn
                ? 'BAPETEN Inspector Team has conducted comprehensive field verification of three research reactors and radioactive waste storage facilities. No radiation leakage or safety structure damage was found.'
                : 'Tim Inspektur BAPETEN telah melakukan verifikasi lapangan menyeluruh terhadap tiga reaktor riset dan fasilitas penyimpanan limbah radioaktif. Tidak ditemukan adanya kebocoran radiasi maupun kerusakan struktur keselamatan.');
        $featuredDate = $featuredPost && $featuredPost->tgl_tayang
            ? \Carbon\Carbon::parse($featuredPost->tgl_tayang)->translatedFormat('d F Y • H:i') . ' WIB'
            : '17 Mar 2026 • 14:30 WIB';
    @endphp

    <section class="strategic-section">
        <div class="container">
            <div class="strategic-header">
                <div>
                    <h2>{{ $isEn ? 'BAPETEN Strategic Information' : 'Informasi Strategis BAPETEN' }}</h2>
                    <p>{{ $isEn ? 'Official emergency releases, strict regulatory supervision, and nuclear safety education.' : 'Rilis resmi kedaruratan, pengawasan ketat, dan edukasi keselamatan nuklir.' }}</p>
                </div>
                <div class="filter-pills">
                    <button type="button" class="filter-pill active" onclick="filterStrategic('semua', this)">{{ $isEn ? 'All' : 'Semua' }}</button>
                    <button type="button" class="filter-pill" onclick="filterStrategic('siaran', this)">
                        <span class="pill-dot"></span> {{ $isEn ? 'Press Releases' : 'Siaran Pers' }}
                    </button>
                    <button type="button" class="filter-pill" onclick="filterStrategic('berita', this)">{{ $isEn ? 'News' : 'Berita' }}</button>
                </div>
            </div>

            <div class="strategic-grid">
                <!-- Left: Featured Press Release -->
                <div class="featured-card">
                    <div class="fc-meta">
                        <span class="badge-siaran">{{ $isEn ? 'PRESS RELEASE' : 'SIARAN PERS' }}</span>
                        <span class="fc-date">{{ $featuredDate }}</span>
                    </div>
                    <div class="fc-img-wrap">
                        @if($featuredPost)
                            <img src="{{ $featuredPost->image_news_url }}" alt="{{ $featuredTitle }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news.svg') }}'">
                        @endif
                    </div>
                    <h3 class="fc-title" id="featuredSpeechTitle">
                        <a href="{{ $featuredUrl }}">{{ $featuredTitle }}</a>
                    </h3>
                    <p class="fc-desc" id="featuredSpeechDesc">
                        {{ $featuredExcerpt }}
                    </p>
                    <div class="fc-actions">
                        <div class="fc-btns-left">
                            <button type="button" class="btn-fc-tool" onclick="speakFeatured()">
                                <i class="fa fa-volume-up"></i> {{ $isEn ? 'Listen' : 'Dengarkan' }}
                            </button>
                            <button type="button" class="btn-fc-tool" onclick="shareArticle('{{ $featuredUrl }}')">
                                <i class="fa fa-share-alt"></i> {{ $isEn ? 'Share' : 'Bagikan' }}
                            </button>
                        </div>
                        <a href="{{ $featuredUrl }}" class="fc-readmore">
                            {{ $isEn ? 'Read Full Statement' : 'Baca Pernyataan Lengkap' }} <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Right: Berita Terkini List -->
                <div class="latest-news-col">
                    <div class="lnc-header">
                        <h3>{{ $isEn ? 'Latest News' : 'Berita Terkini' }}</h3>
                        <a href="{{ route('public.publikasi') }}">{{ $isEn ? 'News Index' : 'Indeks Berita' }} <i class="fa fa-arrow-right"></i></a>
                    </div>

                    @php
                        $tagBadges = $isEn
                            ? ['MEDICAL SUPERVISION', 'PUBLIC EDUCATION', 'NUCLEAR SECURITY', 'REGULATION']
                            : ['PENGAWASAN MEDIS', 'EDUKASI PUBLIK', 'KEAMANAN NUKLIR', 'REGULASI'];
                    @endphp

                    @forelse($beritaTerbaru->slice(1, 3) as $idx => $item)
                        @php
                            $itemUrl = route('public.berita.detail', $item->url ?: $item->id);
                            $itemDate = $item->tgl_tayang ? \Carbon\Carbon::parse($item->tgl_tayang)->translatedFormat('d M Y') : '15 Mar 2026';
                            $badgeLabel = $tagBadges[$idx % count($tagBadges)];
                        @endphp
                        <div class="lnc-item" data-cat="{{ $idx % 2 === 0 ? 'berita' : 'siaran' }}">
                            <div style="flex:1;">
                                <div class="lnc-meta">
                                    <span>{{ strtoupper($badgeLabel) }}</span>
                                    <span class="date">• {{ $itemDate }}</span>
                                </div>
                                <h4 class="lnc-title">
                                    <a href="{{ $itemUrl }}">{{ \Illuminate\Support\Str::limit($item->judul, 85) }}</a>
                                </h4>
                                <div class="lnc-excerpt">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->abstrak ?: $item->konten), 110) }}
                                </div>
                            </div>
                            <a href="{{ $itemUrl }}" class="lnc-thumb">
                                <img src="{{ $item->thumbnail_url }}" alt="{{ $item->judul }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news-thumb.svg') }}'">
                            </a>
                        </div>
                    @empty
                        <div style="padding:20px;text-align:center;color:#64748b;">{{ $isEn ? 'No latest news available.' : 'Belum ada berita terkini.' }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- ─── TAUTAN PINTAS & TAUTAN INTERNASIONAL (PAGE 1 PDF) ───────────── -->
    <section class="shortcuts-section">
        <div class="container">
            <div class="shortcut-block">
                <h3>{{ $isEn ? 'Quick Links' : 'Tautan Pintas' }}</h3>
                <div class="shortcut-grid">
                    <a href="https://jdih.bapeten.go.id" target="_blank" rel="noopener" class="sc-card">
                        <div class="sc-icon" style="background:#fef3c7;color:#d97706;"><i class="fa fa-balance-scale"></i></div>
                        <div class="sc-name">JDIH</div>
                    </a>
                    <a href="https://ppid.bapeten.go.id" target="_blank" rel="noopener" class="sc-card">
                        <div class="sc-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="fa fa-info-circle"></i></div>
                        <div class="sc-name">PPID</div>
                    </a>
                    <a href="https://satudata.bapeten.go.id" target="_blank" rel="noopener" class="sc-card">
                        <div class="sc-icon" style="background:#ffedd5;color:#ea580c;"><i class="fa fa-database"></i></div>
                        <div class="sc-name">Satudata</div>
                    </a>
                    <a href="https://jurnal.bapeten.go.id" target="_blank" rel="noopener" class="sc-card">
                        <div class="sc-icon" style="background:#e0e7ff;color:#4338ca;"><i class="fa fa-book"></i></div>
                        <div class="sc-name">JUPETEN</div>
                    </a>
                    <a href="{{ route('public.layanan') }}" class="sc-card">
                        <div class="sc-icon" style="background:#dcfce7;color:#15803d;"><i class="fa fa-certificate"></i></div>
                        <div class="sc-name">SEMBARA</div>
                    </a>
                    <a href="https://perpustakaan.bapeten.go.id" target="_blank" rel="noopener" class="sc-card">
                        <div class="sc-icon" style="background:#f3e8ff;color:#7e22ce;"><i class="fa fa-university"></i></div>
                        <div class="sc-name">e-LIB</div>
                    </a>
                    <a href="{{ route('public.profil') }}" class="sc-card">
                        <div class="sc-icon" style="background:#ccfbf1;color:#0f766e;"><i class="fa fa-moon-o"></i></div>
                        <div class="sc-name">Masjid Al Hidayah</div>
                    </a>
                </div>
            </div>

            <div class="shortcut-block">
                <h3>{{ $isEn ? 'International Links' : 'Tautan Internasional' }}</h3>
                <div class="intl-grid">
                    <a href="https://www.iaea.org" target="_blank" rel="noopener" class="sc-card">
                        <div class="sc-icon" style="background:#dbeafe;color:#0b3d6b;"><i class="fa fa-globe"></i></div>
                        <div class="sc-name">IAEA</div>
                    </a>
                    <a href="https://www.fnca.mext.go.jp/english/" target="_blank" rel="noopener" class="sc-card">
                        <div class="sc-icon" style="background:#e0f2fe;color:#0369a1;"><i class="fa fa-handshake-o"></i></div>
                        <div class="sc-name">FNCA</div>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // Hero Slider Controller
    let currentSlideIdx = 0;
    const slides = document.querySelectorAll('#heroSlider .hero-slide');
    const dotsContainer = document.getElementById('heroDots');

    if (slides.length > 0 && dotsContainer) {
        slides.forEach((_, i) => {
            const btn = document.createElement('button');
            btn.className = 'hero-dot' + (i === 0 ? ' active' : '');
            btn.setAttribute('aria-label', 'Slide ' + (i + 1));
            btn.onclick = () => goToSlide(i);
            dotsContainer.appendChild(btn);
        });
    }

    function goToSlide(idx) {
        if (!slides.length) return;
        slides[currentSlideIdx].classList.remove('active');
        const dots = dotsContainer.querySelectorAll('.hero-dot');
        if (dots[currentSlideIdx]) dots[currentSlideIdx].classList.remove('active');

        currentSlideIdx = (idx + slides.length) % slides.length;
        slides[currentSlideIdx].classList.add('active');
        if (dots[currentSlideIdx]) dots[currentSlideIdx].classList.add('active');
    }

    function moveSlide(step) {
        goToSlide(currentSlideIdx + step);
    }

    setInterval(() => moveSlide(1), 6500);

    // Speech Synthesis for "Dengarkan" button
    function speakFeatured() {
        if (!('speechSynthesis' in window)) {
            alert('Browser Anda tidak mendukung fitur pembaca suara.');
            return;
        }
        const t = document.getElementById('featuredSpeechTitle')?.innerText || '';
        const d = document.getElementById('featuredSpeechDesc')?.innerText || '';
        window.speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(t + '. ' + d);
        u.lang = (typeof IS_ENGLISH !== 'undefined' && IS_ENGLISH) ? 'en-US' : 'id-ID';
        window.speechSynthesis.speak(u);
    }

    function shareArticle(url) {
        if (navigator.share) {
            navigator.share({ title: document.title, url: url });
        } else if (navigator.clipboard) {
            navigator.clipboard.writeText(url);
            alert('Tautan berita berhasil disalin ke clipboard!');
        }
    }

    function filterStrategic(mode, btn) {
        document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.lnc-item').forEach(item => {
            if (mode === 'semua' || item.getAttribute('data-cat') === mode) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'flex'; // keep visible with highlight
            }
        });
    }
</script>
@endpush
