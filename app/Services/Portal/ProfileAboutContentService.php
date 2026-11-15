<?php

namespace App\Services\Portal;

class ProfileAboutContentService
{
    public function sejarah(): array
    {
        return [
            'kicker' => 'Latar Belakang & Landasan Historis',
            'title' => 'Sejarah Pembentukan BAPETEN',
            'intro' => 'Pengawasan tenaga nuklir di Indonesia berakar dari komitmen bangsa terhadap standar keselamatan internasional yang independen, bebas dari konflik kepentingan dengan lembaga riset dan pemanfaat.',
            'periods' => [
                ['label' => 'Tahun 1954 – 1964: Pembentukan Panitia Negara untuk Penyelidikan Radioaktivite', 'heading' => 'Pembentukan Panitia Negara untuk Penyelidikan Radioaktivite', 'text' => 'Kekhawatiran terhadap dampak percobaan nuklir di kawasan Pasifik mendorong pemerintah membentuk Panitia Negara untuk Penyelidikan Radioaktivite pada 1954. Panitia ini menjadi langkah awal penyelidikan radioaktivitas dan pengawasan pemanfaatan tenaga nuklir di Indonesia.'],
                ['label' => 'Tahun 1958–1964: Pembentukan Lembaga Tenaga Atom', 'heading' => 'Lembaga Tenaga Atom (LTA)', 'text' => 'Pada 1958, dibentuk Lembaga Tenaga Atom (LTA) untuk mengembangkan penelitian dan mengawasi penggunaan tenaga atom. Fungsi penelitian dan pengawasan saat itu masih berada dalam satu lembaga.'],
                ['label' => 'Tahun 1964–1997: Pengembangan Kelembagaan Tenaga Atom', 'heading' => 'Badan Tenaga Atom Nasional (BATAN)', 'text' => 'Pada 1964, LTA berkembang menjadi BATAN yang menjalankan penelitian, pengembangan, dan pengawasan tenaga atom. Seiring meningkatnya pemanfaatan tenaga nuklir, kebutuhan akan lembaga pengawas yang independen semakin menguat.'],
                ['label' => 'Tahun 1997–2001: Pembentukan BAPETEN', 'heading' => 'BAPETEN', 'text' => 'Undang-Undang Nomor 10 Tahun 1997 tentang Ketenaganukliran memisahkan fungsi penelitian dan pengembangan dari fungsi pengawasan. BAPETEN kemudian dibentuk melalui Keputusan Presiden Nomor 76 Tahun 1998, dengan mandat mengawasi pemanfaatan tenaga nuklir di Indonesia.'],
                ['label' => 'Tahun 2001–2025: Penguatan Sistem Pengawasan', 'heading' => 'Penguatan Kelembagaan dan Sistem Pengawasan', 'text' => 'BAPETEN terus memperkuat kelembagaan dan sistem pengawasan melalui regulasi, perizinan, dan inspeksi, dengan cakupan keselamatan, keamanan, dan garda aman (safeguards). Penguatan kompetensi SDM, pendekatan berbasis risiko, serta kesiapsiagaan kedaruratan menjadi bagian penting dalam melindungi pekerja, masyarakat, dan lingkungan hidup.'],
                ['label' => '2025–Sekarang', 'heading' => 'Menyongsong Era Baru Ketenaganukliran', 'text' => 'Sejalan dengan Renstra BAPETEN 2025–2029, pengawasan diarahkan untuk menjawab perkembangan pemanfaatan tenaga nuklir, termasuk kesiapan pengawasan PLTN, pemanfaatan radiasi di bidang kesehatan dan industri, serta penguatan keamanan dan kesiapsiagaan nuklir nasional. BAPETEN berkomitmen mewujudkan pengawasan yang profesional, adaptif, dan bertaraf internasional demi keselamatan masyarakat dan perlindungan lingkungan.'],
            ],
        ];
    }

    public function visiMisi(): array
    {
        return [
            'visi' => [
                'badge' => 'Visi BAPETEN',
                'statement' => '“Terwujudnya Pengawasan Pemanfaatan Tenaga Nuklir yang Berstandar Internasional demi Keselamatan dan Kesejahteraan Bangsa.”',
                'description' => 'Menjadi regulator pemanfaatan tenaga nuklir yang unggul dan tepercaya di tingkat nasional, regional serta dunia internasional dalam melindungi masyarakat, pekerja radiasi, dan kelestarian lingkungan hidup.',
                'source' => 'Sumber: Rencana Strategis BAPETEN 2025-2029.pdf',
            ],
            'strategis_badge' => 'Misi Strategis',
            'misi_intro' => 'Misi BAPETEN Tahun 2025–2029 berpedoman pada Misi Presiden dalam RPJMN dan menjadi landasan pelaksanaan program serta kegiatan untuk mewujudkan visi BAPETEN.',
            'misi_items' => [
                'Menyelenggarakan pengawasan pemanfaatan tenaga nuklir bertaraf internasional.',
                'Memperkuat kapasitas organisasi.',
            ],
            'tujuan_intro' => 'Tujuan strategis merupakan penjabaran visi dan misi BAPETEN untuk memastikan pengawasan pemanfaatan tenaga nuklir berjalan secara profesional, berkelanjutan, serta memenuhi aspek keselamatan, keamanan, dan garda aman (safeguards).',
            'tujuan_items' => [
                'Mewujudkan keselamatan, keamanan, dan garda aman bagi pekerja, masyarakat, serta perlindungan lingkungan hidup.',
                'Indikator: Indeks Keselamatan, Keamanan, dan Garda Aman Nuklir (IKKN).',
                'Meningkatkan kualitas birokrasi yang baik, bersih, melayani, dan berkelanjutan.',
                'Indikator: Indeks Reformasi Birokrasi (IRB).',
            ],
            'sasaran_intro' => 'Sasaran strategis merupakan ukuran keberhasilan BAPETEN dalam mencapai tujuan organisasi selama periode 2025–2029.',
            'sasaran_groups' => [
                [
                    'title' => '1. Meningkatnya efektivitas pengawasan ketenaganukliran',
                    'indicators' => [
                        'Tingkat pemenuhan standar keselamatan dan keamanan nuklir bidang kesehatan, industri, dan lingkungan hidup.',
                        'Tingkat pemenuhan standar keselamatan, keamanan, dan garda aman bidang instalasi dan bahan nuklir.',
                        'Tingkat kesiapan pengawasan PLTN.',
                        'Tingkat ketersediaan infrastruktur pengawasan.',
                    ],
                ],
                [
                    'title' => '2. Meningkatnya tata kelola pemerintahan yang baik, bersih, efektif, dan akuntabel',
                    'indicators' => [
                        'Nilai SAKIP.',
                        'Opini BPK atas laporan keuangan.',
                        'Tingkat maturitas SPIP.',
                        'Indeks Kepuasan Masyarakat.',
                        'Nilai Sistem Merit.',
                        'Nilai SPBE.',
                    ],
                ],
            ],
        ];
    }

    public function tugasFungsi(): array
    {
        return [
            'kicker' => 'MANDAT PERUNDANG-UNDANGAN',
            'title' => 'Tugas Pokok dan Fungsi BAPETEN',
            'tugas_pokok' => 'BAPETEN bertugas melaksanakan pengawasan pemanfaatan tenaga nuklir sesuai dengan ketentuan peraturan perundang-undangan. Pengawasan dilaksanakan melalui regulasi, perizinan, dan inspeksi yang mencakup aspek keselamatan (safety), keamanan (security), dan garda aman (safeguards).',
            'fungsi_intro' => 'Dalam melaksanakan tugasnya, BAPETEN menyelenggarakan fungsi:',
            'fungsi_items' => [
                'Pengkajian dan penyusunan kebijakan nasional di bidang pengawasan tenaga nuklir.',
                'Koordinasi kegiatan fungsional dalam pelaksanaan tugas BAPETEN.',
                'Fasilitasi dan pembinaan terhadap kegiatan instansi pemerintah di bidang pengawasan tenaga nuklir.',
                'Pembinaan dan pelayanan administrasi umum, meliputi perencanaan, organisasi, kepegawaian, keuangan, hukum, kearsipan, persandian, perlengkapan, dan urusan rumah tangga.',
            ],
            'wewenang_intro' => 'Dalam menjalankan fungsi pengawasan, BAPETEN memiliki wewenang:',
            'wewenang_items' => [
                'Menyusun rencana nasional di bidang pengawasan tenaga nuklir.',
                'Merumuskan kebijakan pengawasan tenaga nuklir untuk mendukung pembangunan nasional.',
                'Menetapkan persyaratan akreditasi dan sertifikasi di bidang pengawasan tenaga nuklir.',
                'Merumuskan dan melaksanakan kebijakan tertentu di bidang pengawasan tenaga nuklir.',
                'Merumuskan kebijakan pengawasan pemanfaatan teknologi tinggi yang strategis.',
                'Menetapkan pedoman pengawasan pemanfaatan tenaga nuklir.',
                'Menjamin kesejahteraan, keamanan, dan ketenteraman masyarakat dari bahaya nuklir.',
                'Menjamin keselamatan dan kesehatan pekerja serta masyarakat, dan melindungi lingkungan hidup dari bahaya nuklir.',
                'Mencegah penyimpangan tujuan pemanfaatan bahan nuklir sesuai dengan ketentuan peraturan perundang-undangan.',
            ],
            'dasar_hukum' => [
                'Undang-Undang Nomor 10 Tahun 1997 tentang Ketenaganukliran beserta perubahannya.',
                'Keputusan Presiden Nomor 103 Tahun 2001 tentang Kedudukan, Tugas, Fungsi, Kewenangan, Susunan Organisasi, dan Tata Kerja Lembaga Pemerintah Nondepartemen, sebagaimana telah diubah.',
            ],
        ];
    }
}

