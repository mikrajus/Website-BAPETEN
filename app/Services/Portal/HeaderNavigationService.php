<?php

namespace App\Services\Portal;

use App\Models\MainMenu;
use App\Models\Menu;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class HeaderNavigationService
{
    private const CACHE_KEY_PREFIX = 'portal.header_menu_tree.';

    private const CACHE_TTL_SECONDS = 300;

    /**
     * Menghapus cache navigasi header (dipanggil otomatis saat admin mengubah Menu / MainMenu).
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_PREFIX . 'id');
        Cache::forget(self::CACHE_KEY_PREFIX . 'en');
    }

    /**
     * Mengambil pohon menu header (di-cache 5 menit) dan menandai status `active` sesuai URL request saat ini.
     */
    public function getHeaderMenu(string $locale = 'id'): array
    {
        $normLocale = $locale === 'en' ? 'en' : 'id';

        $items = Cache::remember(
            self::CACHE_KEY_PREFIX . $normLocale,
            self::CACHE_TTL_SECONDS,
            fn () => $this->buildHeaderMenuTree($normLocale)
        );

        foreach ($items as &$item) {
            $item['active'] = $this->isMenuActive((string) ($item['key'] ?? ''), (string) ($item['url'] ?? '#'));
        }
        unset($item);

        return $items;
    }

    /**
     * Mengambil daftar pill navigation halaman dari sub-menu header terkait (Single Source of Truth).
     *
     * @param  list<string>  $paneKeys
     * @return list<array{key: string, label: string, url: string, external: bool, is_pane: bool, children: array<int, array<string, mixed>>}>
     */
    public function getPagePillItems(
        string $sectionKey,
        string $locale = 'id',
        string $queryParam = 'tab',
        array $paneKeys = []
    ): array {
        $headerMenu = $this->getHeaderMenu($locale);
        $section = null;

        foreach ($headerMenu as $item) {
            if (($item['key'] ?? '') === $sectionKey) {
                $section = $item;
                break;
            }
        }

        if (! $section || empty($section['children']) || ! is_array($section['children'])) {
            return [];
        }

        $pills = [];
        foreach (array_values($section['children']) as $idx => $child) {
            $url = (string) ($child['url'] ?? '#');
            $external = (bool) ($child['external'] ?? false);
            $extractedKey = $this->extractQueryParamFromUrl($url, $queryParam);
            $isPane = ! $external && $extractedKey !== null && in_array($extractedKey, $paneKeys, true);

            $pills[] = [
                'key' => $isPane ? $extractedKey : 'link-' . $idx,
                'label' => (string) ($child['label'] ?? ''),
                'url' => $url,
                'external' => $external,
                'is_pane' => $isPane,
                'children' => is_array($child['children'] ?? null) ? $child['children'] : [],
            ];
        }

        return $pills;
    }

    private function extractQueryParamFromUrl(string $url, string $paramName): ?string
    {
        $query = parse_url($url, PHP_URL_QUERY);
        if (! is_string($query) || $query === '') {
            return null;
        }

        parse_str($query, $params);
        $value = $params[$paramName] ?? null;

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }

    private function buildHeaderMenuTree(string $locale = 'id'): array
    {
        $isEn = $locale === 'en';

        // Ambil menu utama dari DB (parent_id kosong, 0, atau 1 [Parent: Menu Utama])
        $topMainMenus = MainMenu::query()
            ->where('id', '!=', 1)
            ->where(function ($q) {
                $q->whereNull('parent_id')
                    ->orWhere('parent_id', 0)
                    ->orWhere('parent_id', 1);
            })
            ->where('status', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $allChildMainMenus = MainMenu::query()
            ->whereNotNull('parent_id')
            ->whereNotIn('parent_id', [0, 1])
            ->where('status', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get()
            ->groupBy('parent_id');

        $topMenusTable = Menu::query()
            ->where('type', '2')
            ->where(function ($q) {
                $q->whereNull('parent')->orWhere('parent', 0);
            })
            ->get();

        $activeSubMenusByParent = Menu::query()
            ->where('type', '2')
            ->whereNotNull('parent')
            ->where('parent', '>', 0)
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get()
            ->groupBy('parent');

        $items = [];
        $hasIconsep = false;

        foreach ($topMainMenus as $mm) {
            $key = $this->detectCoreMenuKey((string) $mm->nama, (string) $mm->slug);

            if ($key === 'beranda') {
                continue;
            }

            if ($key === 'iconsep') {
                $hasIconsep = true;
            }

            $label = $isEn && ! empty($mm->nama_en) ? (string) $mm->nama_en : (string) $mm->nama;
            $url = $this->resolveMenuUrl((string) $mm->url, $key);
            $active = $this->isMenuActive($key, $url);

            $children = $this->buildCombinedSubMenus(
                $key,
                $mm,
                $isEn,
                $topMenusTable,
                $activeSubMenusByParent,
                $allChildMainMenus->get($mm->id, collect())
            );

            $items[] = [
                'id' => $mm->id,
                'key' => $key,
                'label' => $label,
                'url' => $url,
                'external' => $this->isExternalUrl($url),
                'active' => $active,
                'children' => $children,
            ];
        }

        // Pastikan menu I-CoNSEP dari hardcode tetap tampil jika belum ada di tabel main_menu
        if (! $hasIconsep) {
            $items[] = [
                'id' => 'iconsep',
                'key' => 'iconsep',
                'label' => 'I-CoNSEP',
                'url' => route('public.iconsep'),
                'external' => false,
                'active' => request()->routeIs('public.iconsep'),
                'children' => [],
            ];
        }

        return $items;
    }

    public function syncMainMenusToMenuParents(): void
    {
        $topMainMenus = MainMenu::query()
            ->where('id', '!=', 1)
            ->where(function ($q) {
                $q->whereNull('parent_id')
                    ->orWhere('parent_id', 0)
                    ->orWhere('parent_id', 1);
            })
            ->orderBy('order')
            ->get();

        foreach ($topMainMenus as $mm) {
            $name = trim((string) $mm->nama);
            if ($name === '') {
                continue;
            }

            $exists = Menu::query()
                ->where('type', '2')
                ->where(function ($q) {
                    $q->whereNull('parent')->orWhere('parent', 0);
                })
                ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                ->exists();

            if (! $exists) {
                Menu::create([
                    'name' => $name,
                    'english_name' => $mm->nama_en ?: $name,
                    'content' => '',
                    'parent' => null,
                    'route' => $mm->url ?: '#',
                    'order' => (int) $mm->order,
                    'data' => null,
                    'type' => '2',
                    'position' => 2,
                    'is_active' => (int) $mm->status,
                    'is_header' => 1,
                    'kolom' => null,
                ]);
            }
        }

        $this->syncPublikasiSubMenusToDb();
    }

    /**
     * Memastikan 5 sub-menu kategori Publikasi (Berita, Siaran Pers, Pengumuman,
     * Pojok Literasi, Pojok Pengawasan PLTN) terdaftar di tabel `menu` (parent = 8)
     * sehingga dikelola sepenuhnya lewat database (/webgo/menu) tanpa hardcode.
     */
    public function syncPublikasiSubMenusToDb(): void
    {
        $pubParent = Menu::query()
            ->where('type', '2')
            ->where(function ($q) {
                $q->where('id', 8)->orWhereRaw('LOWER(TRIM(name)) = ?', ['publikasi']);
            })
            ->first();

        if (! $pubParent) {
            return;
        }

        $parentId = (int) $pubParent->id;

        // Perbarui #172 (Press Release) agar konsisten sebagai sub-menu Siaran Pers
        $pressMenu = Menu::query()->find(172);
        if ($pressMenu && (int) $pressMenu->parent === $parentId) {
            if (strtolower(trim((string) $pressMenu->name)) === 'press release') {
                $pressMenu->update([
                    'name' => 'Siaran Pers',
                    'english_name' => 'Press Releases',
                    'route' => '/publikasi?kategori=siaran-pers',
                    'order' => 2,
                ]);
            }
        }

        $defaults = [
            ['name' => 'Berita', 'english_name' => 'News', 'route' => '/publikasi?kategori=berita', 'order' => 1],
            ['name' => 'Siaran Pers', 'english_name' => 'Press Releases', 'route' => '/publikasi?kategori=siaran-pers', 'order' => 2],
            ['name' => 'Pengumuman', 'english_name' => 'Announcements', 'route' => '/publikasi?kategori=pengumuman', 'order' => 3],
            ['name' => 'Pojok Literasi', 'english_name' => 'Literacy Corner', 'route' => '/publikasi?kategori=pojok-literasi', 'order' => 4],
            ['name' => 'Pojok Pengawasan PLTN', 'english_name' => 'NPP Supervision Corner', 'route' => '/publikasi?kategori=pojok-pltn', 'order' => 5],
        ];

        foreach ($defaults as $item) {
            $exists = Menu::query()
                ->where('parent', $parentId)
                ->where('type', '2')
                ->where(function ($q) use ($item) {
                    $q->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($item['name'])])
                        ->orWhere('route', $item['route']);
                })
                ->exists();

            if (! $exists) {
                Menu::create([
                    'name' => $item['name'],
                    'english_name' => $item['english_name'],
                    'content' => '',
                    'parent' => $parentId,
                    'route' => $item['route'],
                    'order' => $item['order'],
                    'data' => null,
                    'type' => '2',
                    'position' => 2,
                    'is_active' => 1,
                    'is_header' => 0,
                    'kolom' => null,
                ]);
            }
        }
    }

    /**
     * Menggabungkan sub-menu hardcode PHP (desain baru) dengan sub-menu dari tabel `menu` di DB.
     */
    private function buildCombinedSubMenus(
        string $key,
        MainMenu $mm,
        bool $isEn,
        Collection $topMenusTable,
        Collection $activeSubMenusByParent,
        Collection $childMainMenus
    ): array {
        // 1. Ambil daftar sub-menu utama dari hardcode PHP (hanya yang statusnya aktif di tabel `menu`)
        $activeMenuIds = $activeSubMenusByParent->flatten(1)->pluck('id')->map(fn ($id) => (int) $id)->flip();
        $subMenus = $this->filterActiveCoreSubMenus(
            $this->getCoreSubMenus($key, $isEn, $activeSubMenusByParent),
            $activeMenuIds
        );

        $existingLabels = collect($subMenus)
            ->map(fn ($item) => strtolower(trim($item['label'])))
            ->all();

        $ignoredDuplicates = $this->getMappedLegacyLabels($key);

        // 2. Tambahkan sub-menu aktif dari tabel `menu` di database (beserta sub-submenu Level 3)
        $matchingParentIds = $this->findMatchingMenuTableParentIds($mm, $key, $topMenusTable);

        foreach ($matchingParentIds as $parentId) {
            foreach ($activeSubMenusByParent->get($parentId, collect()) as $sub) {
                $rawNameId = trim(strip_tags((string) $sub->name));
                if (strtolower($rawNameId) === 'press release') {
                    $rawNameId = 'Siaran Pers';
                }
                $rawNameEn = trim(strip_tags((string) ($sub->english_name ?: $sub->name)));
                $label = $isEn ? $rawNameEn : $rawNameId;
                $normId = strtolower($rawNameId);
                $normLabel = strtolower($label);

                if ($label === '' || in_array($normId, $ignoredDuplicates, true) || in_array($normLabel, $existingLabels, true)) {
                    continue;
                }

                $url = $this->resolveSubMenuUrl((string) $sub->route, $rawNameId, $key);
                $thirdLevel = $this->buildThirdLevelFromDb($sub->id, $isEn, $activeSubMenusByParent, $key);

                $subMenus[] = [
                    'id' => $sub->id,
                    'label' => $label,
                    'url' => $url,
                    'external' => $this->isExternalUrl($url),
                    'children' => $thirdLevel,
                ];
                $existingLabels[] = $normLabel;
            }
        }

        // 3. Fallback: jika menu baru di `main_menu` punya child di `main_menu`
        if (empty($subMenus) && $childMainMenus->isNotEmpty()) {
            foreach ($childMainMenus as $childMm) {
                $rawNameId = trim((string) $childMm->nama);
                $rawNameEn = trim((string) ($childMm->nama_en ?: $childMm->nama));
                $label = $isEn ? $rawNameEn : $rawNameId;
                $normLabel = strtolower($label);

                if ($label === '' || in_array($normLabel, $existingLabels, true)) {
                    continue;
                }

                $url = $this->resolveSubMenuUrl((string) $childMm->url, $rawNameId, $key);
                $subMenus[] = [
                    'id' => 'mm-' . $childMm->id,
                    'label' => $label,
                    'url' => $url,
                    'external' => $this->isExternalUrl($url),
                    'children' => [],
                ];
                $existingLabels[] = $normLabel;
            }
        }

        return $subMenus;
    }

    private function filterActiveCoreSubMenus(array $items, Collection $activeMenuIds): array
    {
        $filtered = [];

        foreach ($items as $item) {
            $id = $item['id'] ?? null;
            if (is_int($id) && ! $activeMenuIds->has($id)) {
                continue;
            }

            if (! empty($item['children']) && is_array($item['children'])) {
                $item['children'] = $this->filterActiveCoreSubMenus($item['children'], $activeMenuIds);
            }

            if ($id === 'core-tentang' && empty($item['children'])) {
                continue;
            }

            $filtered[] = $item;
        }

        return $filtered;
    }

    private function buildThirdLevelFromDb(
        int $menuId,
        bool $isEn,
        Collection $activeSubMenusByParent,
        string $parentKey = '',
        array $defaultItems = []
    ): array {
        $items = $defaultItems;
        $existing = collect($items)->map(fn ($i) => strtolower(trim($i['label'])))->all();

        foreach ($activeSubMenusByParent->get($menuId, collect()) as $leaf) {
            $rawNameId = trim(strip_tags((string) $leaf->name));
            $rawNameEn = trim(strip_tags((string) ($leaf->english_name ?: $leaf->name)));
            $label = $isEn ? $rawNameEn : $rawNameId;
            $normLabel = strtolower($label);

            if ($label === '' || in_array($normLabel, $existing, true)) {
                continue;
            }

            $url = match ($menuId) {
                62 => route('public.layanan', ['tab' => 'penunjukan', 'sub' => 'menu-' . $leaf->id]),
                63 => route('public.layanan', ['tab' => 'pekerja-radiasi', 'sub' => 'menu-' . $leaf->id]),
                199 => route('public.layanan', ['tab' => 'petugas-ibn', 'sub' => 'menu-' . $leaf->id]),
                201 => route('public.layanan', ['tab' => 'sertifikasi', 'sub' => 'menu-' . $leaf->id]),
                default => $this->resolveSubMenuUrl((string) $leaf->route, $rawNameId, $parentKey),
            };
            $items[] = [
                'id' => $leaf->id,
                'label' => $label,
                'url' => $url,
                'external' => $this->isExternalUrl($url),
            ];
            $existing[] = $normLabel;
        }

        return $items;
    }

    /**
     * Mengambil label sub-menu dari DB (`menu.english_name` saat EN) apabila sudah diisi admin,
     * dan menggunakan kamus lokalisasi Laravel (`lang/{locale}/portal.php`) sebagai fallback.
     */
    private function resolveCoreMenuLabel(?int $menuId, string $langKey, bool $isEn, Collection $activeMenusById): string
    {
        $locale = $isEn ? 'en' : 'id';
        if ($menuId !== null && $activeMenusById->has($menuId)) {
            $menu = $activeMenusById->get($menuId);
            if ($isEn) {
                $dbEn = trim(strip_tags((string) $menu->english_name));
                $dbId = trim(strip_tags((string) $menu->name));
                if ($dbEn !== '' && strcasecmp($dbEn, $dbId) !== 0) {
                    return $dbEn;
                }
            }
        }

        return __('portal.nav.core.' . $langKey, [], $locale);
    }

    /**
     * Daftar sub-menu inti yang disinkronkan dengan tabel `menu` di DB dan file lokalisasi Laravel.
     */
    private function getCoreSubMenus(string $key, bool $isEn, Collection $activeSubMenusByParent): array
    {
        $activeMenusById = $activeSubMenusByParent->flatten(1)->keyBy('id');

        if ($key === 'profil') {
            return [
                [
                    'id' => 'core-tentang',
                    'label' => $this->resolveCoreMenuLabel(null, 'tentang', $isEn, $activeMenusById),
                    'url' => route('public.profil', ['tab' => 'tentang', 'sub' => 'sejarah']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(50, $isEn, $activeSubMenusByParent, 'profil', [
                        [
                            'id' => 51,
                            'label' => $this->resolveCoreMenuLabel(51, 'sejarah', $isEn, $activeMenusById),
                            'url' => route('public.profil', ['tab' => 'tentang', 'sub' => 'sejarah']),
                            'external' => false,
                        ],
                        [
                            'id' => 53,
                            'label' => $this->resolveCoreMenuLabel(53, 'visi_misi', $isEn, $activeMenusById),
                            'url' => route('public.profil', ['tab' => 'tentang', 'sub' => 'visi-misi']),
                            'external' => false,
                        ],
                        [
                            'id' => 52,
                            'label' => $this->resolveCoreMenuLabel(52, 'tugas_fungsi', $isEn, $activeMenusById),
                            'url' => route('public.profil', ['tab' => 'tentang', 'sub' => 'tugas-fungsi']),
                            'external' => false,
                        ],
                    ]),
                ],
                [
                    'id' => 54,
                    'label' => $this->resolveCoreMenuLabel(54, 'struktur', $isEn, $activeMenusById),
                    'url' => route('public.profil', ['tab' => 'struktur']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(54, $isEn, $activeSubMenusByParent, 'profil'),
                ],
                [
                    'id' => 55,
                    'label' => $this->resolveCoreMenuLabel(55, 'ruang_lingkup', $isEn, $activeMenusById),
                    'url' => route('public.profil', ['tab' => 'ruang-lingkup']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(55, $isEn, $activeSubMenusByParent, 'profil', [
                        [
                            'id' => 216,
                            'label' => $this->resolveCoreMenuLabel(216, 'sekretariat_utama', $isEn, $activeMenusById),
                            'url' => route('public.profil', ['tab' => 'ruang-lingkup']),
                            'external' => false,
                        ],
                        [
                            'id' => 217,
                            'label' => $this->resolveCoreMenuLabel(217, 'kedeputian_pi', $isEn, $activeMenusById),
                            'url' => route('public.profil', ['tab' => 'ruang-lingkup']),
                            'external' => false,
                        ],
                        [
                            'id' => 218,
                            'label' => $this->resolveCoreMenuLabel(218, 'kedeputian_pkn', $isEn, $activeMenusById),
                            'url' => route('public.profil', ['tab' => 'ruang-lingkup']),
                            'external' => false,
                        ],
                    ]),
                ],
                [
                    'id' => 56,
                    'label' => $this->resolveCoreMenuLabel(56, 'arti_logo', $isEn, $activeMenusById),
                    'url' => route('public.profil', ['tab' => 'arti-logo']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(56, $isEn, $activeSubMenusByParent, 'profil'),
                ],
                [
                    'id' => 57,
                    'label' => $this->resolveCoreMenuLabel(57, 'program_prioritas', $isEn, $activeMenusById),
                    'url' => route('public.profil', ['tab' => 'program-prioritas']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(57, $isEn, $activeSubMenusByParent, 'profil'),
                ],
            ];
        }

        if ($key === 'layanan') {
            return [
                [
                    'id' => 58,
                    'label' => $this->resolveCoreMenuLabel(58, 'perizinan', $isEn, $activeMenusById),
                    'url' => route('public.layanan', ['tab' => 'perizinan', 'sub' => 'frzr']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(58, $isEn, $activeSubMenusByParent, 'layanan', [
                        [
                            'label' => $this->resolveCoreMenuLabel(null, 'frzr_full', $isEn, $activeMenusById),
                            'url' => route('public.layanan', ['tab' => 'perizinan', 'sub' => 'frzr']),
                            'external' => false,
                        ],
                        [
                            'label' => $this->resolveCoreMenuLabel(null, 'ibn_full', $isEn, $activeMenusById),
                            'url' => route('public.layanan', ['tab' => 'perizinan', 'sub' => 'ibn']),
                            'external' => false,
                        ],
                    ]),
                ],
                [
                    'id' => 60,
                    'label' => $this->resolveCoreMenuLabel(60, 'inspeksi', $isEn, $activeMenusById),
                    'url' => route('public.layanan', ['tab' => 'inspeksi', 'sub' => 'frzr']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(60, $isEn, $activeSubMenusByParent, 'layanan', [
                        [
                            'label' => $this->resolveCoreMenuLabel(null, 'frzr_full', $isEn, $activeMenusById),
                            'url' => route('public.layanan', ['tab' => 'inspeksi', 'sub' => 'frzr']),
                            'external' => false,
                        ],
                        [
                            'label' => $this->resolveCoreMenuLabel(null, 'ibn_full', $isEn, $activeMenusById),
                            'url' => route('public.layanan', ['tab' => 'inspeksi', 'sub' => 'ibn']),
                            'external' => false,
                        ],
                    ]),
                ],
                [
                    'id' => 62,
                    'label' => $this->resolveCoreMenuLabel(62, 'penunjukan', $isEn, $activeMenusById),
                    'url' => route('public.layanan', ['tab' => 'penunjukan']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(62, $isEn, $activeSubMenusByParent, 'layanan'),
                ],
                [
                    'id' => 63,
                    'label' => $this->resolveCoreMenuLabel(63, 'pekerja_radiasi', $isEn, $activeMenusById),
                    'url' => route('public.layanan', ['tab' => 'pekerja-radiasi']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(63, $isEn, $activeSubMenusByParent, 'layanan'),
                ],
                [
                    'id' => 199,
                    'label' => $this->resolveCoreMenuLabel(199, 'petugas_ibn', $isEn, $activeMenusById),
                    'url' => route('public.layanan', ['tab' => 'petugas-ibn']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(199, $isEn, $activeSubMenusByParent, 'layanan'),
                ],
                [
                    'id' => 201,
                    'label' => $this->resolveCoreMenuLabel(201, 'sertifikasi', $isEn, $activeMenusById),
                    'url' => route('public.layanan', ['tab' => 'sertifikasi']),
                    'external' => false,
                    'children' => $this->buildThirdLevelFromDb(201, $isEn, $activeSubMenusByParent, 'layanan'),
                ],
            ];
        }

        if ($key === 'publikasi') {
            return [];
        }

        return [];
    }

    private function getMappedLegacyLabels(string $key): array
    {
        return match ($key) {
            'profil' => [
                'profil bapeten',
                'sejarah',
                'tusi',
                'visi & misi',
                'visi dan misi',
                'struktur organisasi',
                'lingkup kegiatan',
                'ruang lingkup',
                'arti simbol',
                'arti logo',
                'program prioritas',
            ],
            'layanan' => [
                'b@lis online',
                'perizinan ibn',
                'inspeksi',
                'i-consep',
                'penunjukan sertifikasi',
                'pekerja radiasi',
                'petugas ibn',
                'sertifikasi pb/ta',
                'sertifikasi',
            ],
            'publikasi' => [],
            default => [],
        };
    }

    private function findMatchingMenuTableParentIds(MainMenu $mm, string $key, Collection $topMenusTable): array
    {
        $namesToMatch = array_filter([
            strtolower(trim((string) $mm->nama)),
            strtolower(trim((string) $mm->nama_en)),
            strtolower(trim((string) $mm->slug)),
        ]);

        if ($key === 'survey') {
            $namesToMatch[] = 'survei';
            $namesToMatch[] = 'survey';
        } elseif ($key === 'profil') {
            $namesToMatch[] = 'profil';
        } elseif ($key === 'layanan') {
            $namesToMatch[] = 'layanan publik';
        } elseif ($key === 'publikasi') {
            $namesToMatch[] = 'publikasi';
        }

        return $topMenusTable
            ->filter(function (Menu $menu) use ($namesToMatch) {
                $n = strtolower(trim((string) $menu->name));
                $en = strtolower(trim((string) $menu->english_name));

                return in_array($n, $namesToMatch, true) || ($en !== '' && in_array($en, $namesToMatch, true));
            })
            ->pluck('id')
            ->all();
    }

    private function detectCoreMenuKey(string $nama, string $slug): string
    {
        $n = strtolower(trim($nama));
        $s = strtolower(trim($slug));

        if (in_array($n, ['menu utama', 'beranda', 'home'], true) || in_array($s, ['menu-utama', 'beranda'], true)) {
            return 'beranda';
        }
        if (str_contains($n, 'profil') || str_contains($s, 'profil') || $s === 'profile') {
            return 'profil';
        }
        if (str_contains($n, 'layanan') || str_contains($s, 'layanan')) {
            return 'layanan';
        }
        if (str_contains($n, 'publikasi') || str_contains($s, 'publikasi')) {
            return 'publikasi';
        }
        if (str_contains($n, 'consep') || str_contains($s, 'consep')) {
            return 'iconsep';
        }
        if (str_contains($n, 'kontak') || str_contains($s, 'kontak')) {
            return 'kontak';
        }
        if (str_contains($n, 'survey') || str_contains($n, 'survei') || str_contains($s, 'survey')) {
            return 'survey';
        }
        if ($n === 'berita' || $s === 'berita') {
            return 'berita';
        }
        if ($n === 'info' || $s === 'info') {
            return 'info';
        }

        return $s ?: Str::slug($n);
    }

    private function resolveMenuUrl(string $rawUrl, string $key): string
    {
        $trimmed = trim($rawUrl);

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        return match ($key) {
            'beranda' => route('public.home'),
            'profil' => route('public.profil'),
            'layanan' => route('public.layanan'),
            'publikasi' => route('public.publikasi'),
            'iconsep' => route('public.iconsep'),
            'kontak' => route('public.kontak'),
            'berita' => route('public.publikasi', ['kategori' => 'berita']),
            'info' => route('public.publikasi', ['kategori' => 'pengumuman']),
            default => $this->normalizeLegacyUrl($trimmed),
        };
    }

    private function resolveSubMenuUrl(string $rawUrl, string $label, string $parentKey = ''): string
    {
        $url = trim($rawUrl);
        $lowerLabel = strtolower(trim($label));

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        if ($parentKey === 'profil' && str_starts_with($lowerLabel, 'program prioritas')) {
            return route('public.profil', ['tab' => 'program-prioritas']);
        }

        return $this->normalizeLegacyUrl($url);
    }

    private function normalizeLegacyUrl(string $rawUrl): string
    {
        $url = trim($rawUrl);
        if ($url === '' || str_starts_with($url, '#')) {
            return '#';
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        if (preg_match('/^[a-z0-9.-]+\.bapeten\.go\.id/i', $url)) {
            return 'https://' . $url;
        }

        if (str_contains($url, 'kontak-kami')) {
            return route('public.kontak');
        }

        if (str_contains($url, 'pencarian') && str_contains($url, 'kategori=8')) {
            return route('public.publikasi', ['kategori' => 'siaran-pers']);
        }

        if (str_contains($url, 'pencarian') && str_contains($url, 'kategori=5')) {
            return route('public.publikasi', ['kategori' => 'pengumuman']);
        }

        if (str_contains($url, '/site/beranda')) {
            return route('public.home');
        }

        if (str_contains($url, '/site/dokumen')) {
            return route('public.publikasi');
        }

        $cleanPath = preg_replace('/\?lang=(id|en)$/', '', $url);

        return str_starts_with($cleanPath, '/') ? url($cleanPath) : url('/' . $cleanPath);
    }

    private function isMenuActive(string $key, string $url): bool
    {
        return match ($key) {
            'profil' => request()->routeIs('public.profil'),
            'layanan' => request()->routeIs('public.layanan'),
            'publikasi' => request()->routeIs('public.publikasi') || request()->routeIs('public.berita.detail'),
            'iconsep' => request()->routeIs('public.iconsep'),
            'kontak' => request()->routeIs('public.kontak'),
            default => $url !== '#' && url()->current() === $url,
        };
    }

    private function isExternalUrl(string $url): bool
    {
        if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://')) {
            return false;
        }

        $targetHost = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($targetHost === '') {
            return false;
        }

        $localHosts = array_filter([
            strtolower((string) request()->getHost()),
            strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST)),
            'localhost',
            '127.0.0.1',
        ]);

        return ! in_array($targetHost, $localHosts, true);
    }
}
