@extends('layouts.public')

@section('title', 'I-CoNSEP — BAPETEN')

@push('styles')
<style>
    .iconsep-hero {
        background: linear-gradient(135deg, #0b3d6b 0%, #072849 100%);
        color: #ffffff;
        padding: 42px 0 38px;
        border-bottom: 4px solid #f59e0b;
    }
    .iconsep-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.14);
        color: #fcd34d;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 12px;
        border-radius: 99px;
        letter-spacing: 0.7px;
        margin-bottom: 12px;
    }
    .iconsep-hero h1 {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 8px;
    }
    .iconsep-hero p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.85);
        max-width: 780px;
    }

    .ic-tabs-bar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
    }
    .ic-tabs-nav {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding: 12px 0;
    }
    .ic-tab-btn {
        padding: 10px 18px;
        border-radius: 8px;
        border: none;
        background: transparent;
        font-size: 13.5px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        font-family: inherit;
        white-space: nowrap;
    }
    .ic-tab-btn.active {
        background: var(--bapeten-navy);
        color: #ffffff;
    }

    .ic-body {
        padding: 36px 0 48px;
        background: #f8fafc;
    }
    .ic-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 30px 34px;
        margin-bottom: 36px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .ic-pane { display: none; }
    .ic-pane.active { display: block; }
    .ic-card h2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
    }
    .ic-card p {
        font-size: 14.2px;
        color: #334155;
        line-height: 1.78;
        margin-bottom: 14px;
    }

    .ic-related-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }
    .ic-rel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }
    .ic-rel-thumb {
        height: 135px;
        background: #e2e8f0;
    }
    .ic-rel-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .ic-rel-body {
        padding: 14px;
    }
    @media (max-width: 900px) {
        .ic-related-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')
    <section class="iconsep-hero">
        <div class="container">
            <span class="iconsep-badge">NUCLEAR SECURITY &amp; EMERGENCY PREPAREDNESS</span>
            <h1>I-CoNSEP (Indonesia Center on Nuclear Security and Emergency Preparedness)</h1>
            <p>
                Pusat Koordinasi Nasional Keamanan Nuklir dan Kesiapsiagaan Tanggap Darurat Ketenaganukliran Republik Indonesia.
            </p>
        </div>
    </section>

    <div class="ic-tabs-bar">
        <div class="container">
            <div class="ic-tabs-nav">
                <button type="button" class="ic-tab-btn {{ $tab === 'background' ? 'active' : '' }}" onclick="switchIcTab('background', this)">Background</button>
                <button type="button" class="ic-tab-btn {{ $tab === 'objectives' ? 'active' : '' }}" onclick="switchIcTab('objectives', this)">Objectives &amp; Legals</button>
                <button type="button" class="ic-tab-btn {{ $tab === 'roles' ? 'active' : '' }}" onclick="switchIcTab('roles', this)">Roles</button>
                <button type="button" class="ic-tab-btn {{ $tab === 'activities' ? 'active' : '' }}" onclick="switchIcTab('activities', this)">Activities</button>
                <button type="button" class="ic-tab-btn {{ $tab === 'resources' ? 'active' : '' }}" onclick="switchIcTab('resources', this)">Other Resources</button>
            </div>
        </div>
    </div>

    <section class="ic-body">
        <div class="container">
            <div class="ic-card">
                <div class="ic-pane {{ $tab === 'background' ? 'active' : '' }}" id="ic-background">
                    <h2>Background of I-CoNSEP</h2>
                    <p>
                        <strong>I-CoNSEP (Indonesia Center on Nuclear Security and Emergency Preparedness)</strong> merupakan inisiatif strategis nasional yang dikelola oleh BAPETEN untuk mengintegrasikan sistem pemantauan deteksi radiasi, keamanan bahan nuklir, serta kesiapsiagaan dan penanggulangan kedaruratan nuklir di seluruh wilayah Indonesia.
                    </p>
                    <p>
                        Melalui jaringan <em>Radiation Portal Monitor</em> (RPM) di pelabuhan internasional dan stasiun pemantau radiasi lingkungan otomatis (RDMS), I-CoNSEP mendukung pencegahan lalu lintas ilegal bahan nuklir dan zat radioaktif serta memberikan peringatan dini secara real-time.
                    </p>
                </div>

                <div class="ic-pane {{ $tab === 'objectives' ? 'active' : '' }}" id="ic-objectives">
                    <h2>Objectives &amp; Legal Basis</h2>
                    <p>
                        Landasan hukum pembentukan dan pengoperasian I-CoNSEP mengacu pada Undang-Undang Nomor 10 Tahun 1997 tentang Ketenaganukliran, Peraturan Pemerintah Nomor 54 Tahun 2012 tentang Keselamatan dan Keamanan Instalasi Nuklir, serta Konvensi Internasional Perlindungan Fisik Bahan Nuklir (CPPNM).
                    </p>
                </div>

                <div class="ic-pane {{ $tab === 'roles' ? 'active' : '' }}" id="ic-roles">
                    <h2>Strategic Roles</h2>
                    <p>
                        Mengkoordinasikan respons cepat lintas kementerian/lembaga (BAPETEN, BRIN, Bea Cukai, Polri, TNI, BNPB, dan Kemenkes) dalam menangani insiden kedaruratan radiologi dan keamanan nuklir nasional.
                    </p>
                </div>

                <div class="ic-pane {{ $tab === 'activities' ? 'active' : '' }}" id="ic-activities">
                    <h2>Key Activities</h2>
                    <p>
                        Pelaksanaan latihan penanggulangan kedaruratan nuklir nasional, pemantauan 24/7 melalui ruang kendali NDSC (Nuclear Emergency Data Center), inspeksi keamanan sumber radioaktif kategori 1 dan 2, serta kerja sama pertukaran data ITRAP/ITDB dengan IAEA.
                    </p>
                </div>

                <div class="ic-pane {{ $tab === 'resources' ? 'active' : '' }}" id="ic-resources">
                    <h2>Other Resources &amp; Publications</h2>
                    <p>
                        Dokumen panduan teknis kesiapsiagaan darurat radiologi, peta pemantauan dosis radiasi lingkungan Indonesia, dan direktori kontak darurat NDSC BAPETEN.
                    </p>
                </div>
            </div>

            <h3 style="font-size:20px;font-weight:800;margin-bottom:16px;color:#0f172a;">Berita Lainnya</h3>
            <div class="ic-related-grid">
                @foreach($beritaLainnya as $rel)
                    @php
                        $rUrl = route('public.berita.detail', $rel->url ?: $rel->id);
                    @endphp
                    <div class="ic-rel-card">
                        <a href="{{ $rUrl }}" class="ic-rel-thumb" style="display:block;">
                            <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->judul }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news-thumb.svg') }}'">
                        </a>
                        <div class="ic-rel-body">
                            <div style="font-size:11.5px;color:#64748b;margin-bottom:4px;">{{ $rel->tgl_tayang ? \Carbon\Carbon::parse($rel->tgl_tayang)->translatedFormat('d M Y') : '15 Mar 2026' }}</div>
                            <a href="{{ $rUrl }}" style="font-size:13.5px;font-weight:700;color:#0f172a;line-height:1.4;display:block;">
                                {{ \Illuminate\Support\Str::limit($rel->judul, 75) }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function switchIcTab(name, btn) {
        document.querySelectorAll('.ic-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.ic-pane').forEach(p => p.classList.remove('active'));
        const el = document.getElementById('ic-' + name);
        if (el) el.classList.add('active');
    }
</script>
@endpush

