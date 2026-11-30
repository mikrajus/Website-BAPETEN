<?php

namespace App\Services\Portal;

use App\Models\Menu;
use App\Models\Post;

/**
 * Mengelola katalog data konten untuk halaman Layanan Publik (/layanan-publik),
 * halaman I-CoNSEP (/i-consep), Syarat & Kondisi (/syarat-dan-kondisi), dan Kontak Kami (/kontak-kami).
 */
class ServiceCatalogContentService
{
    public function __construct(
        private readonly LayananPerizinanInspeksiService $perizinanInspeksi,
        private readonly ProfileContentService $profileContent
    ) {}

    /**
     * Statistik distribusi izin aktif per provinsi.
     */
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

    /**
     * Mengambil seluruh data menu pada halaman Layanan Publik (/layanan-publik).
     */
    public function getLayananData(): array
    {
        return [
            'tabs' => $this->layananTabs(),
            'frzr' => $this->perizinanInspeksi->perizinanFrzr(),
            'ibn' => $this->perizinanInspeksi->perizinanIbn(),
            'tahapan_balis' => $this->perizinanInspeksi->tahapanBalis(),
            'dasar_hukum' => $this->perizinanInspeksi->dasarHukum(),
            'inspeksi' => $this->perizinanInspeksi->inspeksi(),
            'extra_panes' => $this->buildAllExtraPanes(),
        ];
    }

    /**
     * Daftar 6 menu tab utama pada halaman Layanan Publik beserta badge-nya.
     */
    private function layananTabs(): array
    {
        return [
            'perizinan' => ['label' => 'Perizinan', 'badge' => 'FRZR & IBN'],
            'inspeksi' => ['label' => 'Inspeksi', 'badge' => 'FRZR & IBN'],
            'penunjukan' => ['label' => 'Penunjukan Sertifikasi', 'badge' => 'LUK/LP'],
            'pekerja-radiasi' => ['label' => 'Pekerja Radiasi', 'badge' => 'PPR/PKZR'],
            'petugas-ibn' => ['label' => 'Petugas IBN', 'badge' => null],
            'sertifikasi' => ['label' => 'Sertifikasi', 'badge' => 'PENGUJI & AHLI'],
        ];
    }

    /**
     * Konten menu Penunjukan Sertifikasi (#62), Pekerja Radiasi (#63),
     * Petugas IBN (#199), dan Sertifikasi (#201) murni dari database dalam satu batch query.
     */
    private function buildAllExtraPanes(): array
    {
        $parentConfig = [
            'penunjukan' => ['id' => 62, 'include_parent_as_sub' => true],
            'pekerja-radiasi' => ['id' => 63, 'include_parent_as_sub' => false],
            'petugas-ibn' => ['id' => 199, 'include_parent_as_sub' => false],
            'sertifikasi' => ['id' => 201, 'include_parent_as_sub' => false],
        ];

        $parentIds = array_column($parentConfig, 'id');

        $menus = Menu::query()
            ->where(function ($q) use ($parentIds) {
                $q->whereIn('id', $parentIds)
                    ->orWhere(function ($sub) use ($parentIds) {
                        $sub->whereIn('parent', $parentIds)
                            ->where('is_active', 1);
                    });
            })
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $parentsById = $menus->whereIn('id', $parentIds)->keyBy('id');
        $childrenByParent = $menus->whereIn('parent', $parentIds)->groupBy('parent');
        $postsByMenuId = $this->resolvePostsForMenus($menus);

        $panes = [];
        foreach ($parentConfig as $paneKey => $cfg) {
            $parentId = $cfg['id'];
            $parentMenu = $parentsById->get($parentId);
            $childMenus = $childrenByParent->get($parentId, collect());

            $panes[$paneKey] = $this->formatDbMenuPane(
                $parentMenu,
                $childMenus,
                $postsByMenuId,
                $cfg['include_parent_as_sub']
            );
        }

        return $panes;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Menu>  $childMenus
     * @param  array<int, Post>  $postsByMenuId
     */
    private function formatDbMenuPane(
        ?Menu $parentMenu,
        $childMenus,
        array $postsByMenuId,
        bool $includeParentAsFirstSubIfHasPost
    ): array {
        $subItems = [];
        $cards = [];

        if ($parentMenu && (int) $parentMenu->is_active === 1) {
            $parentPost = $postsByMenuId[$parentMenu->id] ?? null;
            $parentRawHtml = $parentPost?->konten ?: ((string) $parentMenu->content);
            $parentHtml = $this->profileContent->normalizeContentHtml($parentRawHtml);

            if ($includeParentAsFirstSubIfHasPost || $parentHtml !== '') {
                $parentKey = 'menu-' . $parentMenu->id;
                $parentName = trim(strip_tags((string) $parentMenu->name));
                $parentLabel = $parentPost?->judul ?: $parentName;

                $subItems[$parentKey] = [
                    'key' => $parentKey,
                    'menu_id' => (int) $parentMenu->id,
                    'post_id' => $parentPost?->id,
                    'label' => $parentLabel,
                    'title' => $parentPost?->judul ?: $parentLabel,
                    'route' => (string) $parentMenu->route,
                    'summary' => $parentHtml !== '' ? $this->extractSummaryFromHtml($parentHtml) : '',
                    'content_html' => $parentHtml,
                ];
            }
        }

        foreach ($childMenus as $menu) {
            $post = $postsByMenuId[$menu->id] ?? null;
            $rawName = trim(strip_tags((string) $menu->name));
            $label = $rawName;
            $title = $post?->judul ?: $label;
            $rawHtml = $post?->konten ?: ((string) $menu->content);
            $contentHtml = $this->profileContent->normalizeContentHtml($rawHtml);
            $key = 'menu-' . $menu->id;
            $summary = $contentHtml !== '' ? $this->extractSummaryFromHtml($contentHtml) : '';

            $subItems[$key] = [
                'key' => $key,
                'menu_id' => (int) $menu->id,
                'post_id' => $post?->id,
                'label' => $label,
                'title' => $title,
                'route' => (string) $menu->route,
                'summary' => $summary,
                'content_html' => $contentHtml,
            ];

            if ($summary !== '') {
                $cards[] = [
                    'key' => $key,
                    'title' => $label,
                    'desc' => $summary,
                ];
            }
        }

        $parentTitle = $parentMenu ? trim(strip_tags((string) $parentMenu->name)) : '';

        return [
            'title' => $parentTitle,
            'desc' => '',
            'default_sub' => array_key_first($subItems) ?? '',
            'sub_items' => $subItems,
            'cards' => $cards,
        ];
    }

    /**
     * Mengambil Post terkait untuk sekumpulan record Menu sekaligus (mencegah N+1 query).
     *
     * @param  \Illuminate\Support\Collection<int, Menu>  $menus
     * @return array<int, Post>
     */
    private function resolvePostsForMenus($menus): array
    {
        if ($menus->isEmpty()) {
            return [];
        }

        $slugs = [];
        $postIds = [];
        $menuIds = [];
        $routeLookupByMenu = [];

        foreach ($menus as $menu) {
            $menuIds[] = (int) $menu->id;
            $extracted = $this->extractSlugOrIdFromMenuRoute((string) $menu->route);
            if ($extracted !== null) {
                $routeLookupByMenu[$menu->id] = $extracted;
                if ($extracted['slug'] !== '') {
                    $slugs[] = $extracted['slug'];
                }
                if ($extracted['id'] !== null) {
                    $postIds[] = $extracted['id'];
                }
            }
        }

        $posts = Post::query()
            ->where(function ($q) use ($slugs, $postIds, $menuIds) {
                if (! empty($slugs)) {
                    $q->orWhereIn('url', array_unique($slugs));
                }
                if (! empty($postIds)) {
                    $q->orWhereIn('id', array_unique($postIds));
                }
                if (! empty($menuIds)) {
                    $q->orWhereIn('menu_id', array_unique($menuIds));
                }
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $postsBySlug = [];
        $postsById = [];
        $postsByMenu = [];

        foreach ($posts as $post) {
            $postsById[$post->id] = $post;
            if (! empty($post->url) && ! isset($postsBySlug[$post->url])) {
                $postsBySlug[$post->url] = $post;
            }
            if (! empty($post->menu_id) && ! isset($postsByMenu[$post->menu_id])) {
                $postsByMenu[$post->menu_id] = $post;
            }
        }

        $resolved = [];
        foreach ($menus as $menu) {
            $lookup = $routeLookupByMenu[$menu->id] ?? null;
            if ($lookup !== null) {
                if ($lookup['slug'] !== '' && isset($postsBySlug[$lookup['slug']])) {
                    $resolved[$menu->id] = $postsBySlug[$lookup['slug']];
                    continue;
                }
                if ($lookup['id'] !== null && isset($postsById[$lookup['id']])) {
                    $resolved[$menu->id] = $postsById[$lookup['id']];
                    continue;
                }
            }

            if (isset($postsByMenu[$menu->id])) {
                $resolved[$menu->id] = $postsByMenu[$menu->id];
            }
        }

        return $resolved;
    }

    private function extractSlugOrIdFromMenuRoute(string $route): ?array
    {
        $trimmed = trim($route);
        if ($trimmed === '' || $trimmed === '#') {
            return null;
        }

        if (preg_match('#/berita/(\d+)/([^/?\#]+)#i', $trimmed, $m)) {
            return [
                'id' => (int) $m[1],
                'slug' => trim($m[2]),
            ];
        }

        if (preg_match('#/berita/([^/?\#]+)#i', $trimmed, $m)) {
            $segment = trim($m[1]);

            return [
                'id' => is_numeric($segment) ? (int) $segment : null,
                'slug' => $segment,
            ];
        }

        return null;
    }

    private function extractSummaryFromHtml(string $html): string
    {
        if (preg_match_all('/<p\b[^>]*>(.*?)<\/p>/isu', $html, $matches)) {
            foreach ($matches[1] as $pInner) {
                $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($pInner), ENT_QUOTES, 'UTF-8')) ?? '');
                if ($text === '' || mb_strlen($text) < 40) {
                    continue;
                }

                return $text;
            }
        }

        $fallback = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')) ?? '');

        return mb_strlen($fallback) > 220 ? (mb_substr($fallback, 0, 217) . '...') : $fallback;
    }

    /**
     * Data halaman I-CoNSEP (/i-consep) murni dari database (Menu parent = 61 dan Post terkait).
     */
    public function getIconsepData(): array
    {
        $childMenus = Menu::query()
            ->where('parent', 61)
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $postsByMenuId = $this->resolvePostsForMenus($childMenus);

        $tabs = [];
        $panes = [];

        foreach ($childMenus as $menu) {
            $post = $postsByMenuId[$menu->id] ?? null;
            $label = trim(strip_tags((string) $menu->name));
            $key = $this->resolveIconsepTabKey($label, (int) $menu->id);
            $rawHtml = $post?->konten ?: ((string) $menu->content);
            $contentHtml = $this->profileContent->normalizeContentHtml($rawHtml);

            $rawDate = $post?->tgl_tayang ?: $post?->created_at;
            $formattedDate = $rawDate
                ? \Carbon\Carbon::parse($rawDate)->translatedFormat('d F Y')
                : '';

            $tabs[$key] = [
                'key' => $key,
                'menu_id' => (int) $menu->id,
                'label' => $label,
            ];

            $panes[$key] = [
                'key' => $key,
                'menu_id' => (int) $menu->id,
                'post_id' => $post?->id,
                'label' => $label,
                'title' => $post?->judul ?: $label,
                'date' => $formattedDate,
                'unit' => trim((string) ($post?->sumber ?? '')),
                'views' => number_format((int) ($post?->lihat ?? 0)),
                'content_html' => $contentHtml,
            ];
        }

        return [
            'default_tab' => array_key_first($tabs) ?? '',
            'tabs' => $tabs,
            'panes' => $panes,
        ];
    }

    private function resolveIconsepTabKey(string $label, int $menuId): string
    {
        $lower = strtolower($label);

        return match (true) {
            str_contains($lower, 'background') => 'background',
            str_contains($lower, 'objective') => 'objectives',
            str_contains($lower, 'role') => 'roles',
            str_contains($lower, 'activit') => 'activities',
            str_contains($lower, 'resource') => 'resources',
            default => 'menu-' . $menuId,
        };
    }

    /**
     * Daftar butir Syarat dan Kondisi penggunaan portal (/syarat-dan-kondisi).
     */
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

    /**
     * Daftar kartu informasi kontak resmi BAPETEN (/kontak-kami).
     */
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
}
