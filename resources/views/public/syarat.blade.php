@extends('layouts.public')

@section('title', 'Syarat dan Kondisi — BAPETEN')

@push('styles')
<style>
    .terms-hero {
        background: linear-gradient(135deg, #0b3d6b 0%, #072849 100%);
        color: #ffffff;
        padding: 40px 0 34px;
        border-bottom: 4px solid #f59e0b;
    }
    .terms-hero h1 {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .terms-body {
        padding: 36px 0 52px;
        background: #f8fafc;
    }
    .terms-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 34px 38px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    }
    .terms-list {
        list-style: none;
    }
    .terms-list li {
        display: flex;
        gap: 16px;
        padding: 16px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .terms-list li:last-child {
        border-bottom: none;
    }
    .t-num {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #eff6ff;
        color: var(--bapeten-navy);
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .t-text h4 {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .t-text p {
        font-size: 13.8px;
        color: #475569;
        line-height: 1.68;
    }
</style>
@endpush

@section('content')
    <section class="terms-hero">
        <div class="container">
            <h1>Syarat dan Kondisi Penggunaan Portal Resmi BAPETEN</h1>
            <p style="font-size:14px;opacity:0.88;">Ketentuan hukum, hak cipta, dan kebijakan privasi penggunaan situs web resmi Badan Pengawas Tenaga Nuklir.</p>
        </div>
    </section>

    <section class="terms-body">
        <div class="container">
            <div class="terms-card">
                <ol class="terms-list">
                    <li>
                        <div class="t-num">1</div>
                        <div class="t-text">
                            <h4>Penerimaan Ketentuan</h4>
                            <p>Dengan mengakses dan menggunakan portal resmi Badan Pengawas Tenaga Nuklir (BAPETEN), pengguna dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan kondisi yang berlaku pada situs ini.</p>
                        </div>
                    </li>
                    <li>
                        <div class="t-num">2</div>
                        <div class="t-text">
                            <h4>Hak Kekayaan Intelektual &amp; Kutipan Informasi</h4>
                            <p>Seluruh konten berupa teks berita, regulasi, panduan keselamatan, foto, dan publikasi resmi merupakan milik BAPETEN. Pengutipan diperbolehkan untuk tujuan edukasi dan informasi publik dengan wajib mencantumkan sumber resmi (bapeten.go.id).</p>
                        </div>
                    </li>
                    <li>
                        <div class="t-num">3</div>
                        <div class="t-text">
                            <h4>Keakuratan Informasi Regulasi</h4>
                            <p>Apabila terdapat perbedaan penafsiran antara ringkasan informasi pada halaman web dengan naskah asli Peraturan Perundang-undangan / Peraturan BAPETEN, maka yang berlaku sah secara hukum adalah dokumen resmi yang tercatat dalam Lembaran Negara / JDIH BAPETEN.</p>
                        </div>
                    </li>
                    <li>
                        <div class="t-num">4</div>
                        <div class="t-text">
                            <h4>Keamanan Sistem &amp; Larangan Penyalahgunaan</h4>
                            <p>Pengguna dilarang melakukan tindakan peretasan, pemindaian kerentanan tanpa izin, modifikasi data, atau pengiriman trafik berbahaya yang dapat mengganggu ketersediaan layanan publik dan portal darurat nuklir BAPETEN.</p>
                        </div>
                    </li>
                    <li>
                        <div class="t-num">5</div>
                        <div class="t-text">
                            <h4>Tautan ke Situs Eksternal</h4>
                            <p>Portal ini memuat tautan ke sistem layanan terintegrasi dan lembaga internasional (seperti IAEA, FNCA, SP4N LAPOR). BAPETEN tidak bertanggung jawab atas kebijakan privasi atau perubahan konten pada situs eksternal tersebut.</p>
                        </div>
                    </li>
                    <li>
                        <div class="t-num">6</div>
                        <div class="t-text">
                            <h4>Perlindungan Data Pengunjung</h4>
                            <p>Pencatatan alamat IP dan statistik kunjungan halaman dilakukan semata-mata untuk peningkatan mutu layanan informasi publik dan audit keamanan informasi sesuai standar SPBE nasional.</p>
                        </div>
                    </li>
                    <li>
                        <div class="t-num">7</div>
                        <div class="t-text">
                            <h4>Perubahan Ketentuan &amp; Hukum yang Berlaku</h4>
                            <p>Syarat dan kondisi ini diatur berdasarkan Hukum Negara Kesatuan Republik Indonesia dan dapat diperbarui sewaktu-waktu sesuai perkembangan kebijakan pengelolaan informasi publik BAPETEN.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </section>
@endsection

