<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Informasi Kontak & Identitas Situs Terpusat
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'address' => env('PORTAL_ADDRESS', 'Jl. Gajah Mada No. 8, Petojo Utara, Gambir, Jakarta Pusat 10130'),
        'phone' => env('PORTAL_PHONE', '(021) 6385-4883'),
        'fax' => env('PORTAL_FAX', '(021) 6385-4884'),
        'email' => env('PORTAL_EMAIL', 'info@bapeten.go.id'),
        'helpdesk_email' => env('PORTAL_HELPDESK_EMAIL', 'helpdesk@bapeten.go.id'),
        'default_source' => env('PORTAL_DEFAULT_SOURCE', 'BHKK BAPETEN'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Hotline Kedaruratan 24 Jam
    |--------------------------------------------------------------------------
    */
    'emergency' => [
        'phone_display' => env('PORTAL_EMERGENCY_DISPLAY', '0811-1045-200'),
        'phone_tel' => env('PORTAL_EMERGENCY_TEL', '08111045200'),
        'whatsapp_url' => env('PORTAL_EMERGENCY_WA_URL', 'https://wa.me/628111045200'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Tautan Eksternal & Media Sosial Resmi
    |--------------------------------------------------------------------------
    */
    'links' => [
        'lapor_url' => env('PORTAL_LAPOR_URL', 'https://www.lapor.go.id'),
    ],

    'social' => [
        'instagram' => env('PORTAL_SOCIAL_INSTAGRAM', 'https://www.instagram.com/bapeten'),
        'facebook' => env('PORTAL_SOCIAL_FACEBOOK', 'https://www.facebook.com/bapeten'),
        'tiktok' => env('PORTAL_SOCIAL_TIKTOK', 'https://www.tiktok.com/@bapetenri'),
        'youtube' => env('PORTAL_SOCIAL_YOUTUBE', 'https://www.youtube.com/@BAPETENina'),
        'twitter' => env('PORTAL_SOCIAL_TWITTER', 'https://twitter.com/bapeten'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Pemetaan ID Menu Database (Single Source of Truth)
    |--------------------------------------------------------------------------
    */
    'menus' => [
        'publikasi_parent' => 8,

        'shortcuts' => [
            'quick_links_parent' => 79,
            'intl_links_parent' => 86,
        ],

        'profil' => [
            51 => ['sejarah'],
            52 => ['tusi', 'tugas dan fungsi', 'tugas pokok dan fungsi'],
            53 => ['visi & misi', 'visi dan misi', 'visi misi'],
            54 => ['struktur organisasi'],
            55 => ['lingkup kegiatan', 'ruang lingkup'],
            56 => ['arti simbol', 'arti logo'],
            57 => ['program prioritas'],
        ],

        'layanan' => [
            'perizinan' => ['id' => 58, 'extra_ids' => [59], 'include_parent_as_sub' => true],
            'inspeksi' => ['id' => 60, 'extra_ids' => [], 'include_parent_as_sub' => true],
            'penunjukan' => ['id' => 62, 'extra_ids' => [], 'include_parent_as_sub' => true],
            'pekerja-radiasi' => ['id' => 63, 'extra_ids' => [], 'include_parent_as_sub' => false],
            'petugas-ibn' => ['id' => 199, 'extra_ids' => [], 'include_parent_as_sub' => false],
            'sertifikasi' => ['id' => 201, 'extra_ids' => [], 'include_parent_as_sub' => false],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pemetaan Kode Unit Kerja Legacy (kolom `post.unit_id` pada grafik dashboard)
    |--------------------------------------------------------------------------
    */
    'legacy_unit_map' => [
        111000 => 'Direktorat Pengaturan Pengawasan FRZR',
        112000 => 'Direktorat Pengaturan Pengawasan IBN',
        113000 => 'Pusat Pengkajian Sistem dan Teknologi Pengawasan FRZR',
        114000 => 'Pusat Pengkajian Sistem dan Teknologi Pengawasan IBN',
        115000 => 'Direktorat Keteknikan dan Kesiapsiagaan Nuklir',
        121000 => 'Direktorat Perizinan Fasilitas Radiasi dan Zat Radioaktif',
        123000 => 'Direktorat Inspeksi Fasilitas Radiasi dan Zat Radioaktif',
        124000 => 'Direktorat Inspeksi Instalasi dan Bahan Nuklir',
        131000 => 'Biro Perencanaan, Informasi, dan Keuangan',
        131100 => 'Bagian Data dan Informasi',
        132000 => 'Biro Organisasi dan Umum',
        133000 => 'Biro Hukum, Kerjasama dan Komunikasi Publik',
        161100 => 'Inspektorat',
    ],
];
