<?php

namespace App\Services\Portal;

class ServiceCatalogContentService
{
    public function getLicenseStatsByProvince(): array
    {
        return [
            ['province' => 'DKI Jakarta', 'label' => '3.845 Izin (20.8%)', 'width_class' => 'w-bar-88'],
            ['province' => 'Jawa Barat', 'label' => '3.120 Izin (16.9%)', 'width_class' => 'w-bar-74'],
            ['province' => 'Jawa Timur', 'label' => '2.690 Izin (14.6%)', 'width_class' => 'w-bar-64'],
            ['province' => 'Jawa Tengah', 'label' => '2.115 Izin (11.5%)', 'width_class' => 'w-bar-52'],
            ['province' => 'Banten, Sumatera Utara & Provinsi Lainnya', 'label' => '6.650 Izin (36.2%)', 'width_class' => 'w-bar-94'],
        ];
    }

    public function getLayananData(): array
    {
        return [
            'tabs' => [
                'perizinan' => ['label' => 'Perizinan', 'badge' => 'FRZR & IBN'],
                'inspeksi' => ['label' => 'Inspeksi', 'badge' => 'FRZR & IBN'],
                'penunjukan' => ['label' => 'Penunjukan Sertifikasi', 'badge' => 'LUK/LP'],
                'pekerja-radiasi' => ['label' => 'Pekerja Radiasi', 'badge' => 'PPR/PKZR'],
                'petugas-ibn' => ['label' => 'Petugas IBN', 'badge' => null],
                'sertifikasi' => ['label' => 'Sertifikasi', 'badge' => 'PENGUJI & AHLI'],
            ],
            'frzr' => [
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
            ],
            'ibn' => [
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
            ],
            'tahapan_balis' => [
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
            ],
            'dasar_hukum' => [
                'UU No. 10 Tahun 1997 tentang Ketenaganukliran',
                'PP No. 29 Tahun 2008 tentang Perizinan Pemanfaatan Sumber Radiasi Pengion',
                'Peraturan BAPETEN No. 4 Tahun 2020 tentang Keselamatan Radiasi Medik',
                'PP No. 45 Tahun 2023 tentang Jenis dan Tarif PNBP BAPETEN',
            ],
            'extra_panes' => $this->extraLayananPanes(),
        ];
    }

    public function getIconsepData(): array
    {
        return [
            'tabs' => [
                'background' => ['label' => 'Background'],
                'objectives' => ['label' => 'Objectives & Legals'],
                'roles' => ['label' => 'Roles'],
                'activities' => ['label' => 'Activities'],
                'resources' => ['label' => 'Other Resources'],
            ],
            'panes' => [
                'background' => [
                    'title' => 'Background of I-CoNSEP',
                    'paragraphs' => [
                        'I-CoNSEP (Indonesia Center on Nuclear Security and Emergency Preparedness) merupakan inisiatif strategis nasional yang dikelola oleh BAPETEN untuk mengintegrasikan sistem pemantauan deteksi radiasi, keamanan bahan nuklir, serta kesiapsiagaan dan penanggulangan kedaruratan nuklir di seluruh wilayah Indonesia.',
                        'Melalui jaringan Radiation Portal Monitor (RPM) di pelabuhan internasional dan stasiun pemantau radiasi lingkungan otomatis (RDMS), I-CoNSEP mendukung pencegahan lalu lintas ilegal bahan nuklir dan zat radioaktif serta memberikan peringatan dini secara real-time.',
                    ],
                ],
                'objectives' => [
                    'title' => 'Objectives & Legal Basis',
                    'paragraphs' => [
                        'Landasan hukum pembentukan dan pengoperasian I-CoNSEP mengacu pada Undang-Undang Nomor 10 Tahun 1997 tentang Ketenaganukliran, Peraturan Pemerintah Nomor 54 Tahun 2012 tentang Keselamatan dan Keamanan Instalasi Nuklir, serta Konvensi Internasional Perlindungan Fisik Bahan Nuklir (CPPNM).',
                    ],
                ],
                'roles' => [
                    'title' => 'Strategic Roles',
                    'paragraphs' => [
                        'Mengkoordinasikan respons cepat lintas kementerian/lembaga (BAPETEN, BRIN, Bea Cukai, Polri, TNI, BNPB, dan Kemenkes) dalam menangani insiden kedaruratan radiologi dan keamanan nuklir nasional.',
                    ],
                ],
                'activities' => [
                    'title' => 'Key Activities',
                    'paragraphs' => [
                        'Pelaksanaan latihan penanggulangan kedaruratan nuklir nasional, pemantauan 24/7 melalui ruang kendali NDSC (Nuclear Emergency Data Center), inspeksi keamanan sumber radioaktif kategori 1 dan 2, serta kerja sama pertukaran data ITRAP/ITDB dengan IAEA.',
                    ],
                ],
                'resources' => [
                    'title' => 'Other Resources & Publications',
                    'paragraphs' => [
                        'Dokumen panduan teknis kesiapsiagaan darurat radiologi, peta pemantauan dosis radiasi lingkungan Indonesia, dan direktori kontak darurat NDSC BAPETEN.',
                    ],
                ],
            ],
        ];
    }

    public function getTermsItems(): array
    {
        return [
            ['title' => 'Penerimaan Ketentuan', 'desc' => 'Dengan mengakses dan menggunakan portal resmi Badan Pengawas Tenaga Nuklir (BAPETEN), pengguna dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan kondisi yang berlaku pada situs ini.'],
            ['title' => 'Hak Kekayaan Intelektual & Kutipan Informasi', 'desc' => 'Seluruh konten berupa teks berita, regulasi, panduan keselamatan, foto, dan publikasi resmi merupakan milik BAPETEN. Pengutipan diperbolehkan untuk tujuan edukasi dan informasi publik dengan wajib mencantumkan sumber resmi (bapeten.go.id).'],
            ['title' => 'Keakuratan Informasi Regulasi', 'desc' => 'Apabila terdapat perbedaan penafsiran antara ringkasan informasi pada halaman web dengan naskah asli Peraturan Perundang-undangan / Peraturan BAPETEN, maka yang berlaku sah secara hukum adalah dokumen resmi yang tercatat dalam Lembaran Negara / JDIH BAPETEN.'],
            ['title' => 'Keamanan Sistem & Larangan Penyalahgunaan', 'desc' => 'Pengguna dilarang melakukan tindakan peretasan, pemindaian kerentanan tanpa izin, modifikasi data, atau pengiriman trafik berbahaya yang dapat mengganggu ketersediaan layanan publik dan portal darurat nuklir BAPETEN.'],
            ['title' => 'Tautan ke Situs Eksternal', 'desc' => 'Portal ini memuat tautan ke sistem layanan terintegrasi dan lembaga internasional (seperti IAEA, FNCA, SP4N LAPOR). BAPETEN tidak bertanggung jawab atas kebijakan privasi atau perubahan konten pada situs eksternal tersebut.'],
            ['title' => 'Perlindungan Data Pengunjung', 'desc' => 'Pencatatan alamat IP dan statistik kunjungan halaman dilakukan semata-mata untuk peningkatan mutu layanan informasi publik dan audit keamanan informasi sesuai standar SPBE nasional.'],
            ['title' => 'Perubahan Ketentuan & Hukum yang Berlaku', 'desc' => 'Syarat dan kondisi ini diatur berdasarkan Hukum Negara Kesatuan Republik Indonesia dan dapat diperbarui sewaktu-waktu sesuai perkembangan kebijakan pengelolaan informasi publik BAPETEN.'],
        ];
    }

    public function getKontakCards(): array
    {
        return [
            [
                'icon' => 'fa-building',
                'title' => 'Kantor BAPETEN',
                'items' => [
                    ['label' => 'Gedung A (Kuningan)', 'value' => 'Jl. K.H. Abdul Rohim, Kuningan Barat, Mampang Prapatan, Jakarta Selatan 12710'],
                    ['label' => 'Gedung B & C (Hayam Wuruk)', 'value' => 'Jl. Hayam Wuruk No. 2 - 4, Jakarta Pusat 10120'],
                    ['label' => 'Telepon & Faksimile', 'value' => 'Telp: +(62)(21) 6385 8269-70 | Fax: +(62)(21) 6385 8275'],
                ],
            ],
            [
                'icon' => 'fa-id-card-o',
                'title' => 'Loket Perizinan DPFRZR',
                'items' => [
                    ['label' => 'Lokasi Layanan Tatap Muka & Konsultasi', 'value' => 'Gedung C Lantai Dasar BAPETEN, Jl. Hayam Wuruk No. 2 - 4, Jakarta Pusat'],
                    ['label' => 'Jam Pelayanan', 'value' => 'Senin – Kamis: 08.00 – 16.00 WIB | Jumat: 08.00 – 16.30 WIB'],
                    ['label' => 'Helpdesk Perizinan B@LIS', 'value' => 'dpfrzr@bapeten.go.id | Call Center: (021) 6385 4879'],
                ],
            ],
            [
                'icon' => 'fa-comments-o',
                'title' => 'Hubungan Masyarakat & PPID',
                'items' => [
                    ['label' => 'Biro Hukum, Kerja Sama, dan Komunikasi Publik (BHKK)', 'value' => 'Layanan Permohonan Informasi Publik (PPID) & Pengaduan Masyarakat'],
                    ['label' => 'Email Resmi', 'value' => 'info@bapeten.go.id | kotaksaran@bapeten.go.id'],
                    ['label' => 'Hotline Kedaruratan Nuklir 24 Jam', 'value' => '0811-1045-200', 'highlight' => true],
                ],
            ],
        ];
    }

    private function extraLayananPanes(): array
    {
        return [
            'inspeksi' => [
                'title' => 'Inspeksi Keselamatan & Keamanan Ketenaganukliran',
                'desc' => 'Inspeksi dilaksanakan oleh Inspektur Keselamatan Nuklir BAPETEN secara berkala maupun sewaktu-waktu (inspeksi mendadak/verifikasi) untuk memastikan pemenuhan syarat perizinan, keandalan proteksi radiasi, dan akuntansi bahan nuklir (Safeguards).',
                'cards' => [
                    ['title' => 'Inspeksi FRZR (Medik & Industri)', 'desc' => 'Pemeriksaan dosis paparan radiasi ruang penyinaran, ketersediaan alat ukur radiasi (Surveimeter) terkalibrasi, pemantauan dosis pekerja (TLD/OSL), dan keamanan sumber radioaktif.'],
                    ['title' => 'Inspeksi IBN & Safeguards', 'desc' => 'Inspeksi keselamatan reaktor riset (Serpong, Bandung, Yogyakarta), fasilitas pengolahan limbah radioaktif, serta verifikasi protokol tambahan bersama IAEA.'],
                ],
            ],
            'penunjukan' => [
                'title' => 'Penunjukan Lembaga Uji & Lembaga Pelatihan',
                'desc' => 'BAPETEN memberikan penunjukan resmi kepada lembaga independen yang memenuhi standar kompetensi untuk menyelenggarakan pengujian keselamatan radiasi dan pelatihan SDM ketenaganukliran:',
                'cards' => [
                    ['title' => 'Lembaga Uji Kesesuaian (LUK)', 'desc' => 'Lembaga yang ditunjuk untuk menguji kesesuaian pesawat sinar-X radiologi diagnostik dan intervensional agar menghasilkan citra diagnostik optimal dengan dosis aman.'],
                    ['title' => 'Laboratorium Dosimetri & Kalibrasi', 'desc' => 'Lembaga evaluasi dosis eksterna pekerja radiasi (TLD/OSL) dan kalibrasi alat ukur radiasi serta keluaran sumber radioterapi.'],
                ],
            ],
            'pekerja-radiasi' => [
                'title' => 'Sertifikasi Kompetensi Pekerja Radiasi (PPR)',
                'desc' => 'Layanan ujian lisensi dan penerbitan Surat Izin Bekerja (SIB) bagi Petugas Proteksi Radiasi (PPR) bidang Medik (Tingkat 1 & 2), PPR Industri (Tingkat 1, 2, & 3), Ahli Rangkaian Radiografi (ARR), serta Operator Radiografi Industri (OR).',
                'cards' => [
                    ['title' => 'PPR Bidang Kesehatan (Medik)', 'desc' => 'Wajib dimiliki oleh fasilitas Radioterapi, Kedokteran Nuklir, dan Radiologi Diagnostik/Intervensional untuk mengawasi program proteksi dan keselamatan radiasi di Rumah Sakit.'],
                    ['title' => 'PPR & Pekerja Radiasi Industri', 'desc' => 'Sertifikasi personel untuk kegiatan Uji Tak Rusak (NDT), Well Logging, Gauging, dan fasilitas iradiator kategori I–IV.'],
                ],
            ],
            'petugas-ibn' => [
                'title' => 'Sertifikasi Petugas Instalasi dan Bahan Nuklir (IBN)',
                'desc' => 'Pengujian kompetensi teknis dan keselamatan bagi personel yang mengoperasikan serta memelihara reaktor nuklir dan fasilitas bahan nuklir guna menjamin budaya keselamatan tingkat tinggi.',
                'cards' => [
                    ['title' => 'Operator & Supervisor Reaktor', 'desc' => 'Ujian tulis, ujian lisan, dan ujian praktik ruang kendali utama (Main Control Room) bagi calon Operator Reaktor (OR) dan Supervisor Reaktor (SR).'],
                    ['title' => 'Petugas Proteksi & Perawatan IBN', 'desc' => 'Sertifikasi bagi Petugas Proteksi Radiasi Instalasi Nuklir, Petugas Dosimetri, dan Teknisi Perawatan Mekanik/Instrumen Reaktor.'],
                ],
            ],
            'sertifikasi' => [
                'title' => 'Sertifikasi Zat Radioaktif, Bungkusan & Peralatan Radiasi',
                'desc' => 'Penerbitan sertifikat standar mutu dan keselamatan terhadap zat radioaktif terbungkus, bungkusan pengangkut zat radioaktif (Tipe A dan Tipe B), serta peralatan pembangkit radiasi pengion sebelum diedarkan atau digunakan di Indonesia.',
                'cards' => [],
            ],
        ];
    }
}

