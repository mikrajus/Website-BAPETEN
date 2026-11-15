<?php

namespace App\Services\Portal;

class ProfileContentService
{
    public function __construct(
        private readonly ProfileAboutContentService $aboutContent
    ) {}

    public function getProfilData(): array
    {
        return [
            'tabs' => $this->tabs(),
            'sub_tabs' => [
                'sejarah' => 'Sejarah',
                'visi-misi' => 'Visi Misi',
                'tugas-fungsi' => 'Tugas dan Fungsi',
            ],
            'sejarah' => $this->aboutContent->sejarah(),
            'visi_misi' => $this->aboutContent->visiMisi(),
            'tugas_fungsi' => $this->aboutContent->tugasFungsi(),
            'org_units' => $this->orgUnits(),
            'ruang_lingkup' => $this->ruangLingkup(),
            'arti_logo' => $this->artiLogo(),
            'program_prioritas' => $this->programPrioritas(),
        ];
    }

    private function tabs(): array
    {
        return [
            'tentang' => ['label' => 'Tentang BAPETEN'],
            'struktur' => ['label' => 'Struktur Organisasi'],
            'ruang-lingkup' => ['label' => 'Ruang Lingkup'],
            'arti-logo' => ['label' => 'Arti Logo'],
            'program-prioritas' => ['label' => 'Program Prioritas'],
        ];
    }

    private function orgUnits(): array
    {
        return [
            ['code' => 'PIMPINAN', 'name' => 'Kepala BAPETEN', 'parent' => 'Pimpinan Tertinggi', 'duty' => 'Memimpin pelaksanaan tugas dan fungsi pengawasan tenaga nuklir nasional secara keseluruhan.'],
            ['code' => 'SETAMA', 'name' => 'Sekretariat Utama', 'parent' => 'Kepala BAPETEN', 'duty' => 'Koordinasi pelaksanaan tugas, pembinaan, dan pemberian dukungan administrasi kepada seluruh unit organisasi.'],
            ['code' => 'BIRO PIK', 'name' => 'Biro Perencanaan, Informasi, dan Keuangan', 'parent' => 'Sekretariat Utama', 'duty' => 'Koordinasi perencanaan strategis, pengelolaan anggaran, dan sistem informasi pengawasan.'],
            ['code' => 'BIRO BHKK', 'name' => 'Biro Hukum, Kerja Sama, dan Komunikasi Publik', 'parent' => 'Sekretariat Utama', 'duty' => 'Penyusunan produk hukum, hubungan internasional, layanan informasi publik (PPID), dan kehumasan.'],
            ['code' => 'BIRO BOU', 'name' => 'Biro Organisasi dan Umum', 'parent' => 'Sekretariat Utama', 'duty' => 'Pengelolaan SDM aparatur, tata laksana organisasi, kearsipan, dan layanan umum.'],
            ['code' => 'DEPUTI PI', 'name' => 'Deputi Bidang Perizinan dan Inspeksi', 'parent' => 'Kepala BAPETEN', 'duty' => 'Perumusan dan pelaksanaan kebijakan di bidang perizinan serta inspeksi fasilitas radiasi dan instalasi nuklir.'],
            ['code' => 'DPFRZR', 'name' => 'Direktorat Perizinan Fasilitas Radiasi dan Zat Radioaktif', 'parent' => 'Deputi Perizinan & Inspeksi', 'duty' => 'Pelayanan evaluasi dan penerbitan izin fasilitas radiasi serta zat radioaktif bidang kesehatan dan industri.'],
            ['code' => 'DPIBN', 'name' => 'Direktorat Perizinan Instalasi dan Bahan Nuklir', 'parent' => 'Deputi Perizinan & Inspeksi', 'duty' => 'Evaluasi dan perizinan tapak, konstruksi, komisioning, operasi, dan dekomisioning instalasi nuklir.'],
            ['code' => 'DIFRZR / DIIBN', 'name' => 'Direktorat Inspeksi Fasilitas Radiasi dan Instalasi Nuklir', 'parent' => 'Deputi Perizinan & Inspeksi', 'duty' => 'Pemeriksaan keselamatan radiasi, pengamanan sumber radioaktif, dan verifikasi safeguards.'],
            ['code' => 'DEPUTI PKN', 'name' => 'Deputi Bidang Pengkajian Keselamatan Nuklir', 'parent' => 'Kepala BAPETEN', 'duty' => 'Penyelenggaraan pengkajian ilmiah keselamatan nuklir, penyusunan peraturan, dan kesiapsiagaan darurat.'],
            ['code' => 'DP2FRZR / DP2IBN', 'name' => 'Direktorat Pengaturan Pengawasan Fasilitas Radiasi & Instalasi Nuklir', 'parent' => 'Deputi Pengkajian Keselamatan Nuklir', 'duty' => 'Perumusan peraturan Badan (Perba) dan standar keselamatan ketenaganukliran.'],
            ['code' => 'DKKN', 'name' => 'Direktorat Keteknikan dan Kesiapsiagaan Nuklir', 'parent' => 'Deputi Pengkajian Keselamatan Nuklir', 'duty' => 'Pengelolaan pusat tanggap darurat nuklir nasional (NDSC) dan jaringan deteksi radiasi RPM / I-CoNSEP.'],
            ['code' => 'P2STPIBN / P2STPFRZR', 'name' => 'Pusat Pengkajian Sistem dan Teknologi Pengawasan', 'parent' => 'Deputi Pengkajian Keselamatan Nuklir', 'duty' => 'Pengkajian ilmiah dan teknis keselamatan reaktor, limbah radioaktif, serta proteksi paparan radiasi.'],
            ['code' => 'INSPEKTORAT', 'name' => 'Inspektorat BAPETEN', 'parent' => 'Kepala BAPETEN', 'duty' => 'Pelaksanaan pengawasan intern terhadap kinerja dan akuntabilitas pengelolaan organisasi.'],
            ['code' => 'BDL', 'name' => 'Balai Pendidikan dan Pelatihan', 'parent' => 'Sekretariat Utama', 'duty' => 'Penyelenggaraan pendidikan dan pelatihan peningkatan kompetensi SDM pengawasan ketenaganukliran.'],
        ];
    }

    private function ruangLingkup(): array
    {
        return [
            [
                'heading' => 'LINGKUP KEGIATAN',
                'intro' => 'Undang-Undang Nomor 10 Tahun 1997 tentang Ketenaganukliran mengamanatkan pelaksanaan pengawasan terhadap pemanfaatan tenaga nuklir untuk menjamin keselamatan dan keamanan, serta melindungi pekerja, masyarakat, dan lingkungan hidup. Pengawasan tersebut dilaksanakan oleh Badan Pengawas Tenaga Nuklir (BAPETEN) melalui tiga fungsi utama, yaitu pembuatan peraturan, perizinan, dan inspeksi.',
                'items' => [
                    [
                        'title' => 'Pembuatan Peranturan',
                        'paragraphs' => [
                            'BAPETEN menyusun dan menetapkan ketentuan di bidang keselamatan dan keamanan pemanfaatan tenaga nuklir sesuai dengan kewenangannya. Penyusunan regulasi dilakukan untuk memastikan bahwa setiap kegiatan pemanfaatan tenaga nuklir memenuhi persyaratan keselamatan, keamanan, dan proteksi radiasi. Dalam pelaksanaannya, BAPETEN juga berperan dalam proses pembentukan peraturan perundang-undangan terkait ketenaganukliran sesuai dengan ketentuan yang berlaku.',
                        ],
                    ],
                    [
                        'title' => 'Perizinan',
                        'paragraphs' => [
                            'Setiap pemanfaatan tenaga nuklir yang diwajibkan memiliki izin harus memperoleh perizinan dari BAPETEN sesuai dengan ketentuan peraturan perundang-undangan. Proses perizinan bertujuan memastikan bahwa pemanfaatan tenaga nuklir dilakukan oleh pihak yang memenuhi persyaratan keselamatan dan memiliki kompetensi serta sarana yang sesuai.',
                            'BAPETEN juga terus meningkatkan kesadaran dan kepatuhan masyarakat serta pengguna tenaga nuklir terhadap ketentuan perizinan, termasuk kewajiban yang berkaitan dengan penggunaan sumber radiasi pengion dan peralatan yang memanfaatkan tenaga nuklir.',
                        ],
                    ],
                    [
                        'title' => 'Inspeksi',
                        'paragraphs' => [
                            'BAPETEN melaksanakan inspeksi untuk memastikan kepatuhan pemegang izin terhadap peraturan keselamatan dan persyaratan yang ditetapkan dalam izin. Kegiatan inspeksi mencakup pemeriksaan terhadap aspek keselamatan, fasilitas, peralatan, sumber radiasi, serta pelaksanaan prosedur dan ketentuan proteksi radiasi.',
                            'Melalui inspeksi, BAPETEN mengidentifikasi potensi ketidaksesuaian dan memastikan bahwa tindakan perbaikan yang diperlukan dilaksanakan guna menjaga keselamatan dalam pemanfaatan tenaga nuklir.',
                        ],
                    ],
                ],
            ],
            [
                'heading' => 'KEGIATAN PENUNJANG PENGAWASAN',
                'intro' => 'Selain melaksanakan tiga fungsi utama pengawasan, BAPETEN melakukan sejumlah kegiatan penunjang untuk memperkuat efektivitas pengawasan dan memastikan penerapan ketentuan keselamatan secara berkelanjutan.',
                'items' => [
                    [
                        'title' => 'Penegakan Peraturan',
                        'paragraphs' => [
                            'BAPETEN melaksanakan penegakan peraturan terhadap pelanggaran ketentuan di bidang ketenaganukliran sesuai dengan kewenangan dan peraturan perundang-undangan yang berlaku. Penegakan peraturan bertujuan meningkatkan kepatuhan pemegang izin, mencegah terulangnya pelanggaran, serta melindungi pekerja, masyarakat, dan lingkungan dari potensi bahaya radiasi maupun risiko pemanfaatan tenaga nuklir.',
                        ],
                    ],
                    [
                        'title' => 'Pengkajian Sistem Pengawasan',
                        'paragraphs' => [
                            'BAPETEN secara berkelanjutan melakukan pengkajian dan evaluasi terhadap sistem pengawasan, yang meliputi aspek peraturan, perizinan, dan inspeksi. Kegiatan ini bertujuan mengidentifikasi kebutuhan penyempurnaan kebijakan, meningkatkan efektivitas pelaksanaan pengawasan, serta memastikan sistem pengawasan tetap relevan dengan perkembangan ilmu pengetahuan, teknologi, dan praktik keselamatan nuklir.',
                        ],
                    ],
                    [
                        'title' => 'Kesiapsiagaan Nuklir',
                        'paragraphs' => [
                            'BAPETEN mengembangkan dan melaksanakan kesiapsiagaan nuklir untuk mengantisipasi serta merespons kedaruratan nuklir dan radiologis. Dalam menghadapi kejadian tersebut, BAPETEN berkoordinasi dengan instansi terkait untuk mendukung penilaian situasi, pemantauan radiasi, penyampaian informasi teknis, dan pelaksanaan langkah penanggulangan sesuai dengan kewenangannya.',
                            'Upaya kesiapsiagaan ini bertujuan meminimalkan dampak kedaruratan terhadap pekerja, masyarakat, dan lingkungan, sekaligus mendukung pelaksanaan respons yang cepat, terkoordinasi, dan efektif.',
                        ],
                    ],
                ],
            ],
        ];
    }

    private function artiLogo(): array
    {
        return [
            [
                'title' => 'GARUDA PANCASILA',
                'desc' => 'Garuda Pancasila merupakan lambang negara Republik Indonesia yang menegaskan kedudukan BAPETEN sebagai lembaga pemerintah yang menjalankan tugas pengawasan pemanfaatan tenaga nuklir sesuai dengan peraturan perundang-undangan.',
            ],
            [
                'title' => 'WARNA DASAR PUTIH',
                'desc' => 'Warna putih melambangkan kesucian, ketulusan, dan integritas. Warna ini mencerminkan komitmen BAPETEN untuk melaksanakan tugas pengawasan secara independen, objektif, dan profesional.',
            ],
            [
                'title' => 'LINGKARAN WARNA HITAM',
                'desc' => 'Warna hitam melambangkan ketegasan, kewibawaan, dan profesionalisme. Lingkaran ini merepresentasikan karakter pengawasan BAPETEN yang bersifat cross-cutting, yaitu mencakup berbagai sektor pemanfaatan tenaga nuklir, mulai dari industri, kesehatan, dan lingkungan hingga pertahanan.',
            ],
            [
                'title' => 'LINGKARAN GANDA',
                'desc' => 'Merupakan paduan antara makro dan mikro kosmos yaitu lingkaran kecil melambangkan individu yang profesional dan lingkaran besar melambangkan lembaga sebagai satu kesatuan siklus yang harus sejalan. Sekaligus lingkaran merupakan pelindung negara dari penyimpangan dan penyalahgunaan dari pemanfaatan radioaktif di Indonesia.',
            ],
            [
                'title' => 'INTI ATOM',
                'desc' => 'Inti atom merupakan simbol utama bidang ketenaganukliran yang menjadi objek pengawasan BAPETEN. Simbol ini merepresentasikan tanggung jawab BAPETEN dalam mengawasi pemanfaatan tenaga nuklir agar memenuhi ketentuan keselamatan, keamanan, dan proteksi radiasi demi melindungi pekerja, masyarakat, dan lingkungan hidup.',
            ],
        ];
    }

    private function programPrioritas(): array
    {
        return [
            'title' => 'Program Prioritas BAPETEN',
            'subtitle' => 'Arah kebijakan dan program prioritas BAPETEN diselaraskan dengan Rencana Pembangunan Jangka Menengah Nasional (RPJMN 2025–2029) dan Rencana Kerja Pemerintah (RKP).',
            'arah_kebijakan' => [
                [
                    'title' => 'PENINGKATAN SISTEM PENGAWASAN PEMANFAATAN TENAGA NUKLIR YANG MENDUKUNG INVESTASI',
                    'desc' => 'Memperkuat sistem pengawasan tenaga nuklir yang efektif, transparan, dan memberikan kepastian bagi investasi.',
                    'full' => false,
                ],
                [
                    'title' => 'PEMBANGUNAN SISTEM PENGAWASAN DALAM RANGKA MENYONGSONG PLTN DI INDONESIA',
                    'desc' => 'Membangun sistem pengawasan yang andal untuk mendukung rencana pembangunan dan pengoperasian PLTN di Indonesia.',
                    'full' => false,
                ],
                [
                    'title' => 'PENINGKATAN SISTEM PENGELOLAAN SUMBER RADIASI PENGION BIDANG KESEHATAN DAN INDUSTRI',
                    'desc' => 'Meningkatkan pengawasan pemanfaatan sumber radiasi pengion di sektor kesehatan dan industri untuk menjamin keselamatan dan keamanan.',
                    'full' => false,
                ],
                [
                    'title' => 'PENINGKATAN SISTEM PEMANTAUAN LINGKUNGAN, KEAMANAN, DAN KESIAPSIAGAAN NUKLIR NASIONAL',
                    'desc' => 'Memperkuat pemantauan lingkungan, keamanan, dan kesiapsiagaan nuklir guna mengantisipasi serta menanggulangi kedaruratan nuklir dan radiologis.',
                    'full' => false,
                ],
                [
                    'title' => 'PELAKSANAAN REFORMASI BIROKRASI BERKELANJUTAN',
                    'desc' => 'Mewujudkan tata kelola kelembagaan yang efektif, akuntabel, profesional, dan berorientasi pada peningkatan kualitas pelayanan publik.',
                    'full' => true,
                ],
            ],
            'prioritas_nasional' => [
                [
                    'title' => 'PRIORITAS NASIONAL 2',
                    'intro' => 'Dukungan terhadap Prioritas Nasional 2 diwujudkan melalui dua fokus utama:',
                    'items' => [
                        [
                            'title' => 'Pengembangan Energi Bersih melalui Tenaga Nuklir',
                            'desc' => 'Menyiapkan regulasi, kebijakan, sistem informasi dan pengawasan, sumber daya manusia, teknologi, serta infrastruktur untuk mendukung pembangunan dan pengoperasian PLTN di Indonesia.',
                        ],
                        [
                            'title' => 'Penguatan Pengelolaan Limbah B3 dan Zat Radioaktif',
                            'desc' => 'Menyempurnakan regulasi dan sistem pengelolaan limbah radioaktif sesuai perkembangan teknologi dan kondisi terkini, sekaligus mendorong penyelesaian permasalahan limbah radioaktif tak bertuan.',
                        ],
                    ],
                ],
                [
                    'title' => 'PRIORITAS NASIONAL 4',
                    'intro' => 'Dukungan terhadap Prioritas Nasional 4 difokuskan pada optimalisasi pemanfaatan ilmu pengetahuan, teknologi, dan inovasi, khususnya di bidang ketenaganukliran, melalui dua aspek berikut:',
                    'items' => [
                        [
                            'title' => 'Penguatan Pengawasan Pemanfaatan Tenaga Nuklir',
                            'desc' => 'Mengoptimalkan penyusunan regulasi, perizinan, dan inspeksi untuk memastikan pemanfaatan tenaga nuklir yang aman dan damai di sektor kesehatan, industri, penelitian, serta instalasi dan bahan nuklir di seluruh wilayah Indonesia.',
                        ],
                        [
                            'title' => 'Peningkatan Pengawasan Tenaga Nuklir di Bidang Kesehatan',
                            'desc' => 'Memperkuat pengawasan perizinan dan inspeksi terhadap fasilitas, bahan, instalasi, serta petugas di bidang radiologi, kedokteran nuklir, dan radioterapi guna mendukung peningkatan kualitas pelayanan kesehatan, termasuk di daerah terpencil dan sulit dijangkau.',
                        ],
                    ],
                ],
            ],
        ];
    }
}
