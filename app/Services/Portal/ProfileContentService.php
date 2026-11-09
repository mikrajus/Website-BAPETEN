<?php

namespace App\Services\Portal;

class ProfileContentService
{
    public function getProfilData(): array
    {
        return [
            'tabs' => $this->tabs(),
            'sub_tabs' => [
                'sejarah' => 'Sejarah',
                'visi-misi' => 'Visi Misi',
                'tugas-fungsi' => 'Tugas dan Fungsi',
            ],
            'timeline' => $this->timeline(),
            'misi' => $this->misi(),
            'tugas_fungsi' => $this->tugasFungsi(),
            'org_branches' => $this->orgBranches(),
            'org_unit_list' => $this->orgUnitList(),
            'ruang_lingkup' => $this->ruangLingkup(),
            'arti_logo' => $this->artiLogo(),
            'program_prioritas' => $this->programPrioritas(),
        ];
    }

    private function tabs(): array
    {
        return [
            'tentang' => ['icon' => 'fa-building-o', 'label' => 'Tentang BAPETEN'],
            'struktur' => ['icon' => 'fa-sitemap', 'label' => 'Struktur Organisasi'],
            'ruang-lingkup' => ['icon' => 'fa-shield', 'label' => 'Ruang Lingkup'],
            'arti-logo' => ['icon' => 'fa-certificate', 'label' => 'Arti Logo'],
            'program-prioritas' => ['icon' => 'fa-bullseye', 'label' => 'Program Prioritas'],
        ];
    }

    private function timeline(): array
    {
        return [
            ['year' => '1954 — Panitia Negara Penyelidikan Radioaktivitet', 'text' => 'Pembentukan tim nasional pertama pemantau radioaktivitas lingkungan di Indonesia.'],
            ['year' => '1964 — UU No. 31 Tahun 1964 tentang Ketentuan-Ketentuan Pokok Tenaga Atom', 'text' => 'Payung hukum awal pemanfaatan dan pengaturan tenaga atom nasional.'],
            ['year' => '1997 — UU No. 10 Tahun 1997 tentang Ketenaganukliran', 'text' => 'Pemisahan kelembagaan antara badan pelaksana (promosi/riset) dan badan pengawas independen.'],
            ['year' => '1998 — Berdirinya BAPETEN (Keppres No. 76 Tahun 1998)', 'text' => 'BAPETEN resmi berdiri sebagai LPND/LPNK yang bertanggung jawab langsung kepada Presiden RI.'],
        ];
    }

    private function misi(): array
    {
        return [
            ['badge' => '1', 'title' => 'Penguatan Regulasi & Standar', 'desc' => 'Menyusun dan menetapkan regulasi ketenaganukliran yang komprehensif, adaptif, dan selaras dengan standar keselamatan internasional.'],
            ['badge' => '2', 'title' => 'Perizinan & Inspeksi Prima', 'desc' => 'Melaksanakan layanan perizinan berbasis risiko (B@LIS) dan inspeksi pengawasan yang objektif, transparan, serta tepat waktu.'],
            ['badge' => '3', 'title' => 'Kesiapsiagaan Darurat Nuklir', 'desc' => 'Meningkatkan infrastruktur deteksi dini, keamanan sumber radioaktif, dan kesiapsiagaan tanggap darurat nuklir nasional.'],
            ['badge' => '4', 'title' => 'Tata Kelola Birokrasi Bersih', 'desc' => 'Mewujudkan tata kelola pemerintahan yang bersih, akuntabel, dan bebas korupsi melalui pembangunan Zona Integritas WBK/WBBM.'],
        ];
    }

    private function tugasFungsi(): array
    {
        return [
            ['icon' => 'fa-gavel', 'title' => 'Perumusan Kebijakan Nasional', 'desc' => 'Perumusan kebijakan dan strategi nasional di bidang pengawasan pemanfaatan tenaga nuklir.'],
            ['icon' => 'fa-check-square-o', 'title' => 'Penyelenggaraan Perizinan', 'desc' => 'Evaluasi keselamatan dan penerbitan izin bagi instalasi nuklir serta fasilitas radiasi di bidang medis dan industri.'],
            ['icon' => 'fa-search', 'title' => 'Pelaksanaan Inspeksi & Penegakan', 'desc' => 'Pemeriksaan kepatuhan fasilitas terhadap syarat keselamatan radiasi dan keamanan bahan nuklir.'],
            ['icon' => 'fa-shield', 'title' => 'Garda Aman (Safeguards)', 'desc' => 'Pelaksanaan verifikasi dan akuntansi bahan nuklir untuk memastikan pemanfaatan semata-mata bagi tujuan damai.'],
        ];
    }

    private function orgBranches(): array
    {
        return [
            [
                'icon' => 'fa-building',
                'title' => 'SEKRETARIAT UTAMA',
                'units' => [
                    ['code' => 'BIRO PIK', 'name' => 'Biro Perencanaan, Informasi & Keuangan', 'modal_role' => 'Biro Perencanaan, Informasi, dan Keuangan', 'modal_head' => 'Kepala Biro PIK', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Koordinasi perencanaan strategis, pengelolaan anggaran, dan sistem informasi pengawasan.'],
                    ['code' => 'BIRO BHKK', 'name' => 'Biro Hukum, Kerja Sama & Komunikasi Publik', 'modal_role' => 'Biro Hukum, Kerja Sama, dan Komunikasi Publik', 'modal_head' => 'Kepala Biro BHKK', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Penyusunan produk hukum, hubungan internasional, dan kehumasan BAPETEN.'],
                    ['code' => 'BIRO BOU', 'name' => 'Biro Organisasi dan Umum', 'modal_role' => 'Biro Organisasi dan Umum', 'modal_head' => 'Kepala Biro BOU', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Pengelolaan SDM aparatur, tata laksana organisasi, dan layanan umum.'],
                ],
            ],
            [
                'icon' => 'fa-check-circle',
                'title' => 'DEPUTI PERIZINAN & INSPEKSI',
                'units' => [
                    ['code' => 'DIREKTORAT DPFRZR', 'name' => 'Direktorat Perizinan Fasilitas Radiasi & Zat Radioaktif', 'modal_role' => 'Direktorat Perizinan FRZR (DPFRZR)', 'modal_head' => 'Direktur DPFRZR', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Pelayanan perizinan fasilitas radiasi dan zat radioaktif bidang kesehatan dan industri.'],
                    ['code' => 'DIREKTORAT DPIBN', 'name' => 'Direktorat Perizinan Instalasi & Bahan Nuklir', 'modal_role' => 'Direktorat Perizinan IBN (DPIBN)', 'modal_head' => 'Direktur DPIBN', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Evaluasi dan perizinan tapak, konstruksi, komisioning, dan operasi instalasi nuklir.'],
                    ['code' => 'DIREKTORAT INSPEKSI', 'name' => 'Direktorat Inspeksi FRZR & IBN', 'modal_role' => 'Direktorat Inspeksi FRZR & IBN', 'modal_head' => 'Direktur Inspeksi', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Inspeksi keselamatan radiasi, pengamanan sumber radioaktif, dan verifikasi safeguards.'],
                ],
            ],
            [
                'icon' => 'fa-flask',
                'title' => 'DEPUTI PENGKAJIAN KESELAMATAN',
                'units' => [
                    ['code' => 'DIREKTORAT PENGATURAN', 'name' => 'Direktorat Pengaturan Fasilitas Radiasi & Instalasi Nuklir', 'modal_role' => 'Direktorat Pengaturan Pengawasan (DP2FRZR & DP2IBN)', 'modal_head' => 'Direktur Pengaturan', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Perumusan peraturan Badan (Perba) dan standar keselamatan ketenaganukliran.'],
                    ['code' => 'DIREKTORAT DKKN', 'name' => 'Direktorat Keteknikan & Kesiapsiagaan Nuklir', 'modal_role' => 'Direktorat Keteknikan dan Kesiapsiagaan Nuklir (DKKN)', 'modal_head' => 'Direktur DKKN', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Pengelolaan pusat tanggap darurat nuklir nasional (NDSC) dan portal deteksi radiasi RPM.'],
                    ['code' => 'PUSAT PENGKAJIAN', 'name' => 'Pusat Pengkajian Sistem & Teknologi Pengawasan', 'modal_role' => 'Pusat Pengkajian (P2STPIBN & P2STPFRZR)', 'modal_head' => 'Kepala Pusat Pengkajian', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Pengkajian ilmiah dan teknis keselamatan reaktor, limbah radioaktif, dan paparan radiasi.'],
                ],
            ],
        ];
    }

    private function orgUnitList(): array
    {
        return [
            ['icon' => 'fa-user-tie', 'title' => 'Sekretariat Utama', 'desc' => 'Koordinasi Administrasi, Hukum, Perencanaan & SDM', 'modal_role' => 'Sekretariat Utama', 'modal_head' => 'Sekretaris Utama BAPETEN', 'modal_rank' => 'Eselon I.a', 'modal_desc' => 'Koordinasi pelaksanaan tugas, pembinaan, dan pemberian dukungan administrasi kepada seluruh unit organisasi di lingkungan BAPETEN.'],
            ['icon' => 'fa-check', 'title' => 'Deputi Bidang Perizinan dan Inspeksi', 'desc' => 'DPFRZR, DPIBN, Direktorat Inspeksi FRZR & IBN', 'modal_role' => 'Deputi Bidang Perizinan dan Inspeksi', 'modal_head' => 'Deputi Perizinan & Inspeksi', 'modal_rank' => 'Eselon I.a', 'modal_desc' => 'Perumusan dan pelaksanaan kebijakan di bidang perizinan dan inspeksi instalasi nuklir serta fasilitas radiasi.'],
            ['icon' => 'fa-flask', 'title' => 'Deputi Bidang Pengkajian Keselamatan Nuklir', 'desc' => 'P2STPIBN, P2STPFRZR, DP2IBN, DP2FRZR, DKKN', 'modal_role' => 'Deputi Bidang Pengkajian Keselamatan Nuklir', 'modal_head' => 'Deputi Pengkajian Keselamatan Nuklir', 'modal_rank' => 'Eselon I.a', 'modal_desc' => 'Penyelenggaraan pengkajian ilmiah, perumusan regulasi, dan kesiapsiagaan darurat nuklir.'],
            ['icon' => 'fa-graduation-cap', 'title' => 'Inspektorat & Balai Pendidikan dan Pelatihan', 'desc' => 'Pengawasan Intern & Pengembangan Kompetensi SDM', 'modal_role' => 'Inspektorat & Balai Diklat', 'modal_head' => 'Inspektur & Kepala BDL', 'modal_rank' => 'Eselon II.a', 'modal_desc' => 'Pengawasan intern akuntabilitas kinerja serta penyelenggaraan pendidikan dan pelatihan ketenaganukliran.'],
        ];
    }

    private function ruangLingkup(): array
    {
        return [
            ['title' => '1. PERATURAN (REGULASI)', 'desc' => 'Penyusunan Peraturan Pemerintah dan Peraturan BAPETEN (Perba) mengenai keselamatan radiasi, keamanan zat radioaktif, pertanggungjawaban kerugian nuklir, serta pengelolaan limbah radioaktif.'],
            ['title' => '2. PERIZINAN (LICENSING)', 'desc' => 'Setiap pemanfaatan tenaga nuklir wajib memiliki izin BAPETEN melalui evaluasi keselamatan yang ketat dan sertifikasi kompetensi bagi Petugas Proteksi Radiasi (PPR) serta pekerja radiasi.'],
            ['title' => '3. INSPEKSI (INSPECTION)', 'desc' => 'Pemeriksaan berkala maupun sewaktu-waktu oleh Inspektur Keselamatan Nuklir untuk memastikan pemegang izin mematuhi seluruh persyaratan keselamatan, keamanan, dan safeguards.'],
        ];
    }

    private function artiLogo(): array
    {
        return [
            ['badge' => 'A', 'tone' => 'badge-tone-amber', 'title' => 'Lintasan Orbit Elektron & Inti Atom', 'desc' => 'Melambangkan ilmu pengetahuan dan teknologi ketenaganukliran yang diawasi secara presisi demi kesejahteraan bangsa.'],
            ['badge' => 'B', 'tone' => 'badge-tone-navy', 'title' => 'Perisai Lingkaran Pelindung', 'desc' => 'Melambangkan fungsi perlindungan terhadap pekerja, masyarakat, dan lingkungan hidup dari potensi bahaya radiasi.'],
            ['badge' => 'C', 'tone' => 'badge-tone-blue', 'title' => 'Warna Biru Tua (Navy)', 'desc' => 'Melambangkan kedalaman ilmu pengetahuan, kewibawaan institusi, ketenangan, dan keandalan pengawasan.'],
            ['badge' => 'D', 'tone' => 'badge-tone-gold', 'title' => 'Warna Kuning Emas & Putih', 'desc' => 'Melambangkan keluhuran pengabdian, integritas moral yang bersih (WBK/WBBM), dan energi yang bermanfaat.'],
        ];
    }

    private function programPrioritas(): array
    {
        return [
            ['badge' => '01', 'title' => 'Kesiapan Pengawasan PLTN Pertama Indonesia', 'desc' => 'Penyempurnaan regulasi tapak, desain, dan konstruksi Pembangkit Listrik Tenaga Nuklir (PLTN) termasuk Small Modular Reactor (SMR).'],
            ['badge' => '02', 'title' => 'Modernisasi Sistem Perizinan Terintegrasi B@LIS 2.5', 'desc' => 'Integrasi penuh perizinan berbasis risiko dengan sistem OSS Kementerian Investasi/BKPM untuk kemudahan berusaha yang tetap menjamin keselamatan.'],
            ['badge' => '03', 'title' => 'Jaringan Deteksi Radiasi Nasional (RPM & I-CoNSEP)', 'desc' => 'Pemasangan dan pemeliharaan Radiation Portal Monitor di pelabuhan utama serta pemantauan radiasi lingkungan secara waktu nyata (real-time).'],
            ['badge' => '04', 'title' => 'Pengawasan Fasilitas Radioterapi & Kedokteran Nuklir', 'desc' => 'Percepatan evaluasi keselamatan untuk mendukung pemerataan layanan rumah sakit rujukan kanker di seluruh provinsi Indonesia.'],
        ];
    }
}

