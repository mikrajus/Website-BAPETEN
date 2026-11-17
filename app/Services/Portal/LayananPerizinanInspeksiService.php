<?php

namespace App\Services\Portal;

/**
 * Menyediakan data konten terstruktur untuk menu Perizinan (FRZR & IBN)
 * dan menu Inspeksi (FRZR & IBN) pada halaman Layanan Publik (/layanan-publik).
 */
class LayananPerizinanInspeksiService
{
    /**
     * Konten sub-tab Perizinan Fasilitas Radiasi dan Zat Radioaktif (FRZR).
     */
    public function perizinanFrzr(): array
    {
        return [
            'title' => 'Perizinan Fasilitas Radiasi dan Zat Radioaktif (FRZR)',
            'unit' => 'Direktorat Perizinan Fasilitas Radiasi dan Zat Radioaktif (DPFRZR)',
            'desc' => 'Melayani permohonan izin baru, perpanjangan, pengalihan, pengangkutan, ekspor/impor zat radioaktif, serta pelepasan dari pengawasan untuk seluruh fasilitas kesehatan dan industri di Indonesia melalui sistem satu pintu terpadu BALIS 2.5 Online yang terhubung dengan Online Single Submission (OSS RBA).',
            'sectors' => [
                [
                    'icon' => 'fa-stethoscope',
                    'title' => 'Bidang Medik dan Kesehatan',
                    'items' => [
                        'Radiologi Diagnostik & Intervensional (Sinar-X, C-Arm, Dental, CT-Scan)',
                        'Radioterapi (LINAC, Co-60 Teleterapi, Brakhiterapi)',
                        'Kedokteran Nuklir (Kamera Gamma, SPECT-CT, PET-CT, Radiofarmaka)',
                    ],
                ],
                [
                    'icon' => 'fa-industry',
                    'title' => 'Bidang Industri & Penelitian',
                    'items' => [
                        'Radiografi Industri Gamma (Ir-192, Se-75, Co-60) & X-Ray Crawler',
                        'Well-Logging Eksplorasi Migas & Geofisika (Am-Be, Cs-137)',
                        'Gauging Industri (Ketebalan, Densitas, Level Ketinggian)',
                        'Iradiator Gamma Industri & Pembangkit Radiasi Riset',
                    ],
                ],
            ],
        ];
    }

    /**
     * Konten sub-tab Perizinan Instalasi dan Bahan Nuklir (IBN).
     */
    public function perizinanIbn(): array
    {
        return [
            'welcome' => [
                'title' => 'Selamat Datang',
                'paragraphs' => [
                    'Menjawab tantangan dan tuntutan dalam meningkatkan efisiensi, efektivitas, dan transparansi proses bisnis serta mekanisme kerja dalam sistem manajemen pemerintahan sesuai dengan Peraturan Presiden Nomor 81 Tahun 2010 tentang Grand Design Reformasi Birokrasi 2010-2025 menuju pemerintahan yang baik (Good Governance), Badan Pengawas Tenaga Nuklir (BAPETEN) meluncurkan Aplikasi BAPETEN Licensing and Inspection System Online (Balis Online).',
                    'Aplikasi Balis Online adalah sistem informasi pengawasan pemanfaatan tenaga nuklir yang bekerja secara realtime online berbasis web dalam jaringan internet yang dibangun dengan perangkat lunak Open Source untuk memfasilitasi layanan publik dalam proses perizinan instalasi dan bahan nuklir (IBN) - Licensing for Nuclear Installation and Nuclear Operators (L-NINO).',
                    'Aplikasi Balis L-NINO merupakan integrasi dari proses perizinan dan petugas instalasi bahan nuklir. Selain itu, aplikasi ini juga terhubung secara real time online dengan portal Indonesia National Single Window (INSW) Bea Cukai dan Sistem Pembayaran PNBP Online (SIMPONI) Ditjen Anggaran – Kementerian Keuangan RI dan sistem Online Single Submission (OSS).',
                ],
            ],
            'card' => [
                'title' => 'Perizinan Instalasi Bahan Nuklir (IBN)',
                'unit' => 'Direktorat Perizinan Instalasi dan Bahan Nuklir (DPIBN BAPETEN)',
                'desc' => 'Melaksanakan perizinan tapak, konstruksi, komisioning, operasi, dan dekomisioning untuk instalasi nuklir non-reaktor, reaktor nuklir riset, instalasi fabrikasi bahan bakar nuklir, instalasi pengolahan limbah radioaktif, serta persiapan regulasi pembangunan PLTN/SMR di Indonesia.',
                'stages_title' => '5 TAHAPAN PERIZINAN PLTN',
                'stages' => [
                    ['num' => 1, 'label' => 'Izin Tapak'],
                    ['num' => 2, 'label' => 'Izin Konstruksi'],
                    ['num' => 3, 'label' => 'Izin Komisioning'],
                    ['num' => 4, 'label' => 'Izin Operasi'],
                    ['num' => 5, 'label' => 'Dekomisioning'],
                ],
            ],
            'konsultasi' => [
                'title' => 'KONSULTASI TEKNIS PRA-LISENSI PLTN',
                'desc' => 'BAPETEN membuka meja konsultasi regulasi untuk calon pengembang PLTN komersial dan Small Modular Reactor (SMR) di Indonesia.',
                'email' => 'dpibn@bapeten.go.id',
            ],
        ];
    }

    /**
     * Daftar 5 tahapan proses perizinan daring BALIS 2.5.
     */
    public function tahapanBalis(): array
    {
        return [
            [
                'num' => 1,
                'title' => 'Registrasi Akun Perusahaan & OSS RBA',
                'desc' => 'Pemohon mendaftarkan institusi/perusahaan dengan NIB yang telah terintegrasi dengan portal OSS.',
            ],
            [
                'num' => 2,
                'title' => 'Pengunggahan Dokumen Teknis & Keselamatan',
                'desc' => 'Menyertakan sertifikat uji kesesuaian, surat penunjukan Petugas Proteksi Radiasi (PPR), bukti pemantauan dosis pekerja (TLD), program proteksi dan keselamatan radiasi.',
            ],
            [
                'num' => 3,
                'title' => 'Evaluasi & Verifikasi Administrasi-Teknis',
                'desc' => 'Evaluator BAPETEN memeriksa kelengkapan persyaratan keselamatan radiasi dan kelaikan operasional peralatan (Standar SLA: 7-14 hari kerja).',
            ],
            [
                'num' => 4,
                'title' => 'Penerbitan Kode Billing PNBP (SIMPONI)',
                'desc' => 'Pembayaran biaya resmi PNBP sesuai PP No. 45 Tahun 2023 disetor langsung ke Kas Negara tanpa perantara.',
            ],
            [
                'num' => 5,
                'title' => 'Penerbitan KTUN Elektronik Tersertifikasi BSrE',
                'desc' => 'Izin diterbitkan secara digital dengan QR-Code verifikasi dan tanda tangan elektronik yang sah menurut hukum.',
            ],
        ];
    }

    /**
     * Daftar regulasi dasar hukum perizinan ketenaganukliran.
     */
    public function dasarHukum(): array
    {
        return [
            'UU No. 10 Tahun 1997 tentang Ketenaganukliran',
            'PP No. 29 Tahun 2008 tentang Perizinan Pemanfaatan Sumber Radiasi Pengion',
            'Peraturan BAPETEN No. 4 Tahun 2020 tentang Keselamatan Radiasi Medik',
            'PP No. 45 Tahun 2023 tentang Jenis dan Tarif PNBP BAPETEN',
        ];
    }

    /**
     * Konten menu Inspeksi (sub-tab FRZR, sub-tab IBN, dan kartu Transparansi).
     */
    public function inspeksi(): array
    {
        return [
            'frzr' => [
                'title' => 'Inspeksi Fasilitas Radiasi dan Zat Radioaktif (FRZR)',
                'unit' => 'Direktorat Inspeksi Fasilitas Radiasi dan Zat Radioaktif (DIFRZR BAPETEN)',
                'desc' => 'Inspektur BAPETEN melaksanakan pengawasan langsung di lapangan terhadap kepatuhan pemegang izin dalam menjamin proteksi keselamatan pekerja, pasien medik, masyarakat, dan kelestarian lingkungan hidup dari paparan radiasi pengion yang tidak semestinya.',
                'sectors' => [
                    [
                        'title' => 'Inspeksi Rutin/Berkala',
                        'desc' => 'Pemeriksaan yang sudah direncanakan dan dijadwalkan secara berkala dalam program tahunan BAPETEN. Inspeksi ini bertujuan untuk memantau kepatuhan pemegang izin terhadap persyaratan keselamatan radiasi secara terus-menerus.',
                    ],
                    [
                        'title' => 'Inspeksi Khusus',
                        'desc' => 'Pemeriksaan yang bersifat insidental atau reaktif. Inspeksi ini dilakukan di luar jadwal rutin karena adanya kondisi mendesak, seperti laporan kecelakaan radiasi, adanya indikasi pelanggaran berat, keluhan masyarakat, atau sebagai tindak lanjut atas temuan kritis sebelumnya.',
                    ],
                ],
            ],
            'ibn' => [
                'title' => 'Inspeksi Instalasi Bahan Nuklir (IBN)',
                'unit' => 'Direktorat Inspeksi Instalasi dan Bahan Nuklir (DIIBN) BAPETEN',
                'desc' => 'Mengawasi kelaikan teknis reaktor nuklir riset, instalasi fabrikasi bahan bakar nuklir, pengelolaan limbah radioaktif, dan pemenuhan keselamatan rekayasa struktur, sistem, dan komponen (SSK) demi mencegah insiden nuklir tingkat tinggi.',
                'btn' => [
                    'label' => 'Akses Balis Smile',
                    'url' => 'https://balis.bapeten.go.id',
                ],
            ],
            'transparansi' => [
                'title' => 'TRANSPARANSI HASIL INSPEKSI',
                'desc' => 'BAPETEN memberikan dokumen Laporan Hasil Inspeksi (LHI) kepada pemegang izin atau fasilitas yang diperiksa.',
                'btn_label' => 'Lihat jadwal inspeksi',
                'btn_url' => 'https://balis.bapeten.go.id',
            ],
        ];
    }
}

