@extends('layouts.public')

@section('title', 'Kontak Kami — BAPETEN')

@push('styles')
<style>
    .kontak-hero {
        background: linear-gradient(135deg, #0b3d6b 0%, #072849 100%);
        color: #ffffff;
        padding: 40px 0 34px;
        border-bottom: 4px solid #f59e0b;
    }
    .kontak-hero h1 {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .kontak-body {
        padding: 36px 0 52px;
        background: #f8fafc;
    }
    .map-frame-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .kontak-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }
    .k-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 4px solid var(--bapeten-navy);
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }
    .k-card h3 {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .k-card h3 i {
        color: var(--bapeten-navy);
    }
    .k-item {
        font-size: 13.5px;
        color: #334155;
        margin-bottom: 10px;
        line-height: 1.6;
    }
    .k-item strong {
        color: #0f172a;
        display: block;
        font-size: 12px;
        text-transform: uppercase;
        color: #64748b;
    }
    @media (max-width: 900px) {
        .kontak-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <section class="kontak-hero">
        <div class="container">
            <h1>Kontak Kami</h1>
            <p style="font-size:14px;opacity:0.88;">Hubungi kantor pusat, loket pelayanan perizinan, atau layanan kehumasan Badan Pengawas Tenaga Nuklir.</p>
        </div>
    </section>

    <section class="kontak-body">
        <div class="container">
            <!-- Map Box (Page 24 PDF) -->
            <div class="map-frame-box">
                <iframe
                    title="Lokasi Kantor Pusat BAPETEN"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=106.814%2C-6.168%2C106.826%2C-6.158&amp;layer=mapnik"
                    style="width:100%;height:340px;border:0;display:block;">
                </iframe>
            </div>

            <div class="kontak-grid">
                <!-- Col 1: Kantor BAPETEN -->
                <div class="k-card">
                    <h3><i class="fa fa-building"></i> Kantor BAPETEN</h3>
                    <div class="k-item">
                        <strong>Gedung A (Kuningan)</strong>
                        Jl. K.H. Abdul Rohim, Kuningan Barat, Mampang Prapatan, Jakarta Selatan 12710
                    </div>
                    <div class="k-item">
                        <strong>Gedung B &amp; C (Hayam Wuruk)</strong>
                        Jl. Hayam Wuruk No. 2 - 4, Jakarta Pusat 10120
                    </div>
                    <div class="k-item">
                        <strong>Telepon &amp; Faksimile</strong>
                        Telp: +(62)(21) 6385 8269-70<br>
                        Fax: +(62)(21) 6385 8275
                    </div>
                </div>

                <!-- Col 2: Loket Perizinan DPFRZR -->
                <div class="k-card">
                    <h3><i class="fa fa-id-card-o"></i> Loket Perizinan DPFRZR</h3>
                    <div class="k-item">
                        <strong>Lokasi Layanan Tatap Muka &amp; Konsultasi</strong>
                        Gedung C Lantai Dasar BAPETEN, Jl. Hayam Wuruk No. 2 - 4, Jakarta Pusat
                    </div>
                    <div class="k-item">
                        <strong>Jam Pelayanan</strong>
                        Senin – Kamis: 08.00 – 16.00 WIB<br>
                        Jumat: 08.00 – 16.30 WIB
                    </div>
                    <div class="k-item">
                        <strong>Helpdesk Perizinan B@LIS</strong>
                        dpfrzr@bapeten.go.id | Call Center: (021) 6385 4879
                    </div>
                </div>

                <!-- Col 3: Hubungan Masyarakat -->
                <div class="k-card">
                    <h3><i class="fa fa-comments-o"></i> Hubungan Masyarakat &amp; PPID</h3>
                    <div class="k-item">
                        <strong>Biro Hukum, Kerja Sama, dan Komunikasi Publik (BHKK)</strong>
                        Layanan Permohonan Informasi Publik (PPID) &amp; Pengaduan Masyarakat
                    </div>
                    <div class="k-item">
                        <strong>Email Resmi</strong>
                        info@bapeten.go.id<br>
                        kotaksaran@bapeten.go.id
                    </div>
                    <div class="k-item">
                        <strong>Hotline Kedaruratan Nuklir 24 Jam</strong>
                        <span style="color:#d92d20;font-weight:800;">0811-1045-200</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

