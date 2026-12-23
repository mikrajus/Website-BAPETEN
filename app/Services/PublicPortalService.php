<?php

namespace App\Services;

use App\Models\Pimpinan;
use App\Models\Post;
use App\Models\Slider;
use App\Models\UnitKerja;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PublicPortalService
{
    public const BAHASA_ID = '1';

    public const BAHASA_EN = '2';

    private const LIST_COLUMNS = [
        'id',
        'bahasa',
        'url',
        'judul',
        'judul_en',
        'thumbnail',
        'image_news',
        'abstrak',
        'abstrak_en',
        'sumber',
        'status_id',
        'kategori_id',
        'tgl_tayang',
        'created_at',
        'lihat',
    ];

    public function resolveBahasaCode(string $locale): string
    {
        return $locale === 'en' ? self::BAHASA_EN : self::BAHASA_ID;
    }

    /**
     * Filter query post sesuai bahasa aktif.
     * - Bahasa Inggris ('en'): menampilkan post khusus bahasa Inggris (bahasa = '2')
     *   MAUPUN post dual-bahasa yang sudah memiliki konten/judul bahasa Inggris (`judul_en`).
     * - Bahasa Indonesia ('id'): menampilkan post bahasa Indonesia (bahasa = '1').
     */
    private function applyLocaleFilter($query, string $locale)
    {
        if ($locale === 'en') {
            return $query->where(function ($sub) {
                $sub->where('bahasa', self::BAHASA_EN)
                    ->orWhere(function ($en) {
                        $en->whereNotNull('judul_en')
                            ->where('judul_en', '!=', '');
                    });
            });
        }

        return $query->where('bahasa', self::BAHASA_ID);
    }

    public function getVisitorStats(): array
    {
        return Cache::remember('portal.visitor_stats', 120, function (): array {
            try {
                $now = now();
                $todayStr = $now->toDateString();
                $weekStart = $now->copy()->startOfWeek()->toDateTimeString();
                $weekEnd = $now->copy()->endOfWeek()->toDateTimeString();
                $year = (int) $now->year;
                $month = (int) $now->month;

                $row = DB::table('log')
                    ->selectRaw(
                        'COUNT(*) as total,
                         SUM(CASE WHEN DATE(created_at) = ? THEN 1 ELSE 0 END) as today,
                         SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as week,
                         SUM(CASE WHEN YEAR(created_at) = ? AND MONTH(created_at) = ? THEN 1 ELSE 0 END) as month,
                         SUM(CASE WHEN YEAR(created_at) = ? THEN 1 ELSE 0 END) as year',
                        [$todayStr, $weekStart, $weekEnd, $year, $month, $year]
                    )
                    ->first();

                return [
                    'today' => (int) ($row->today ?? 0),
                    'week' => (int) ($row->week ?? 0),
                    'month' => (int) ($row->month ?? 0),
                    'year' => (int) ($row->year ?? 0),
                    'total' => (int) ($row->total ?? 0),
                ];
            } catch (\Throwable $e) {
                return [
                    'today' => 0,
                    'week' => 0,
                    'month' => 0,
                    'year' => 0,
                    'total' => 0,
                ];
            }
        });
    }

    public function getActiveSliders(?int $limit = null, ?string $locale = null): Collection
    {
        $activeLocale = $locale ?? app()->getLocale();

        $query = Slider::where('is_active', 1)
            ->orderByDesc('id');

        if ($activeLocale === 'en') {
            $query->where(function ($sub) {
                $sub->where(function ($q) {
                    $q->whereNotNull('title_en')->where('title_en', '!=', '');
                })->orWhere(function ($q) {
                    $q->whereNotNull('description_en')->where('description_en', '!=', '');
                });
            });
        }

        if ($limit !== null && $limit > 0) {
            $query->take($limit);
        }

        return $query->get();
    }

    public function getLatestNews(string $locale, int $limit = 8): Collection
    {
        $query = Post::with('kategori:id,nama_kategori,nama_kategori_en')
            ->where('status_id', 1)
            ->where('kategori_id', 2);

        $this->applyLocaleFilter($query, $locale);

        return $query->orderByDesc('id')
            ->take($limit)
            ->get();
    }

    public function getIconsepNews(string $locale, int $limit = 4): Collection
    {
        $query = Post::with('kategori:id,nama_kategori,nama_kategori_en')
            ->select(self::LIST_COLUMNS)
            ->where('status_id', 1)
            ->where('kategori_id', 7);

        $this->applyLocaleFilter($query, $locale);

        $posts = $query->orderByDesc('id')
            ->take($limit)
            ->get();

        return $posts->isNotEmpty() ? $posts : $this->getLatestNews($locale, $limit);
    }

    public function getPressReleases(string $locale, int $limit = 4): Collection
    {
        $query = Post::with('kategori:id,nama_kategori,nama_kategori_en')
            ->where('status_id', 1)
            ->where('kategori_id', 8);

        $this->applyLocaleFilter($query, $locale);

        return $query->orderByDesc('id')
            ->take($limit)
            ->get();
    }

    /**
     * Mengambil daftar tab kategori pada halaman Publikasi (/publikasi) langsung dari
     * sub-menu aktif di bawah Menu Publikasi (parent = 8) dan tabel `post_kategori`.
     */
    public function getPublicationCategories(string $locale): array
    {
        $isEn = $locale === 'en';

        $activeKategoris = \App\Models\PostKategori::query()
            ->where('is_active', '1')
            ->orderBy('id')
            ->get(['id', 'nama_kategori', 'nama_kategori_en']);

        $kategorisById = $activeKategoris->keyBy('id');

        $pubMenus = \App\Models\Menu::query()
            ->where('parent', 8)
            ->where('type', '2')
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $categories = [];

        foreach ($pubMenus as $menu) {
            $slug = $this->detectPublicationSlugFromMenu($menu);
            if ($slug === null) {
                continue;
            }

            $katId = $this->resolvePublicationKategoriId($slug, $menu, $activeKategoris);
            if ($katId === null) {
                continue;
            }

            $katModel = $kategorisById->get($katId);
            $rawLabel = '';
            if ($isEn) {
                $rawLabel = trim(strip_tags((string) ($menu->english_name ?: ($katModel?->nama_kategori_en ?: $menu->name))));
            } else {
                $rawLabel = trim(strip_tags((string) $menu->name));
            }
            if ($rawLabel === '') {
                continue;
            }

            $label = (! $isEn && strtolower($rawLabel) === 'press release')
                ? ($katModel?->nama_kategori ?: $rawLabel)
                : $rawLabel;

            $categories[$slug] = [
                'label' => $label,
                'id' => $katId,
                'menu_id' => (int) $menu->id,
                'url' => route('public.publikasi', ['kategori' => $slug]),
            ];
        }

        return $categories;
    }

    private function resolvePublicationKategoriId(string $slug, \App\Models\Menu $menu, Collection $activeKategoris): ?int
    {
        $menuNameSlug = \Illuminate\Support\Str::slug(trim(strip_tags((string) $menu->name)));
        $menuEnSlug = \Illuminate\Support\Str::slug(trim(strip_tags((string) $menu->english_name)));

        $aliases = match ($slug) {
            'berita' => ['berita', 'berita-bapeten', 'news'],
            'siaran-pers' => ['siaran-pers', 'press-release', 'press-releases'],
            'pengumuman' => ['pengumuman', 'announcement', 'announcements'],
            'pojok-literasi' => ['pojok-literasi', 'literasi'],
            'pojok-pltn' => ['pojok-pltn', 'pojok-pengawasan-pltn'],
            default => [],
        };

        $candidates = array_values(array_unique(array_filter(array_merge([$slug, $menuNameSlug, $menuEnSlug], $aliases))));

        foreach ($activeKategoris as $kategori) {
            $katSlug = \Illuminate\Support\Str::slug((string) $kategori->nama_kategori);
            if (in_array($katSlug, $candidates, true)) {
                return (int) $kategori->id;
            }
        }

        return null;
    }

    private function detectPublicationSlugFromMenu(\App\Models\Menu $menu): ?string
    {
        $route = strtolower(trim((string) $menu->route));
        $name = strtolower(trim(strip_tags((string) $menu->name)));

        if (preg_match('/[?&]kategori=([a-z0-9_-]+)/i', $route, $m)) {
            $param = strtolower($m[1]);
            if ($param === '8') {
                return 'siaran-pers';
            }
            if ($param === '5') {
                return 'pengumuman';
            }
            if ($param === '2') {
                return 'berita';
            }
            if ($param === '10') {
                return 'pojok-pltn';
            }

            return $param;
        }

        return match (true) {
            $name === 'berita' || $name === 'news' => 'berita',
            str_contains($name, 'siaran pers') || str_contains($name, 'press release') => 'siaran-pers',
            str_contains($name, 'pengumuman') || str_contains($name, 'announcement') => 'pengumuman',
            str_contains($name, 'literasi') => 'pojok-literasi',
            str_contains($name, 'pltn') => 'pojok-pltn',
            default => null,
        };
    }

    public function getPaginatedPublications(
        string $locale,
        string $kategoriSlug,
        string $searchQuery = '',
        int $perPage = 10
    ): LengthAwarePaginator {
        $categories = $this->getPublicationCategories($locale);
        $kategoriId = $categories[$kategoriSlug]['id'] ?? null;

        $query = Post::with('kategori:id,nama_kategori,nama_kategori_en')
            ->select(self::LIST_COLUMNS)
            ->where('status_id', 1)
            ->orderByDesc('id');

        $this->applyLocaleFilter($query, $locale);

        if ($kategoriId === null) {
            $query->whereRaw('1 = 0');
        } else {
            $query->where('kategori_id', (int) $kategoriId);
        }

        if ($searchQuery !== '') {
            $query->where(function ($sub) use ($searchQuery) {
                $sub->where('judul', 'like', "%{$searchQuery}%")
                    ->orWhere('judul_en', 'like', "%{$searchQuery}%")
                    ->orWhere('abstrak', 'like', "%{$searchQuery}%")
                    ->orWhere('abstrak_en', 'like', "%{$searchQuery}%")
                    ->orWhere('konten', 'like', "%{$searchQuery}%")
                    ->orWhere('konten_en', 'like', "%{$searchQuery}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findPostBySlugOrId(string $slug, string $locale): Post
    {
        $post = Post::with('kategori:id,nama_kategori,nama_kategori_en')
            ->where('url', $slug)
            ->orWhere('id', is_numeric($slug) ? (int) $slug : -1)
            ->first();

        if (! $post) {
            $fallbackQuery = Post::with('kategori:id,nama_kategori,nama_kategori_en')
                ->where('status_id', 1)
                ->orderByDesc('id');
            $this->applyLocaleFilter($fallbackQuery, $locale);
            $post = $fallbackQuery->firstOrFail();
        }

        return $post;
    }

    public function incrementPostViews(int $postId): void
    {
        try {
            DB::table('post')->where('id', $postId)->increment('lihat');
        } catch (\Throwable $e) {
            // Abaikan apabila koneksi database sedang read-only
        }
    }

    public function getRelatedPosts(int $excludePostId, string $locale, int $limit = 4): Collection
    {
        $query = Post::with('kategori:id,nama_kategori,nama_kategori_en')
            ->select(self::LIST_COLUMNS)
            ->where('status_id', 1)
            ->where('id', '!=', $excludePostId);

        $this->applyLocaleFilter($query, $locale);

        return $query->orderByDesc('id')
            ->take($limit)
            ->get();
    }

    public function getPimpinanList(string $locale = 'id'): Collection
    {
        $items = Pimpinan::with('unitKerjaRel')
            ->whereHas('unitKerjaRel', fn ($q) => $q->forLocale($locale))
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return $items->sort(function (Pimpinan $a, Pimpinan $b): int {
            $kepalaCmp = ($b->isKepalaBapeten() ? 1 : 0) <=> ($a->isKepalaBapeten() ? 1 : 0);
            if ($kepalaCmp !== 0) {
                return $kepalaCmp;
            }

            $urutanCmp = ((int) $a->urutan ?: ($a->unitKerjaRel?->urutan ?? PHP_INT_MAX))
                <=> ((int) $b->urutan ?: ($b->unitKerjaRel?->urutan ?? PHP_INT_MAX));
            if ($urutanCmp !== 0) {
                return $urutanCmp;
            }

            $unitCmp = ($a->unitKerjaRel?->urutan ?? PHP_INT_MAX) <=> ($b->unitKerjaRel?->urutan ?? PHP_INT_MAX);
            if ($unitCmp !== 0) {
                return $unitCmp;
            }

            return ((int) $a->id <=> (int) $b->id);
        })->values();
    }

    public function getUnitKerjaList(string $locale = 'id'): Collection
    {
        return UnitKerja::with('pimpinan')
            ->forLocale($locale)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();
    }

    public function getOrgChartImageUrl(): ?string
    {
        $menu = \App\Models\Menu::find(54);
        $slugFromRoute = '';
        if ($menu && preg_match('#/berita/(?:\d+/)?([^/?\#]+)#i', (string) $menu->route, $m)) {
            $slugFromRoute = trim($m[1]);
        }

        $post = ($slugFromRoute !== '' ? Post::where('url', $slugFromRoute)->orderByDesc('updated_at')->orderByDesc('id')->first() : null)
            ?? Post::where('menu_id', 54)->orderByDesc('updated_at')->orderByDesc('id')->first()
            ?? Post::where('url', 'struktur-organisasi-bapeten-114017')->orderByDesc('id')->first()
            ?? Post::whereRaw('LOWER(TRIM(judul)) = ?', ['struktur organisasi bapeten'])->orderByDesc('id')->first();

        if (! $post) {
            return null;
        }

        $konten = $post->localizedKonten();
        if (is_string($konten) && $konten !== '' && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $konten, $match)) {
            $src = html_entity_decode($match[1], ENT_QUOTES, 'UTF-8');

            return preg_replace('#^https?://(?:127\.0\.0\.1|localhost)(?::\d+)?/uploads/#i', '/uploads/', $src) ?? $src;
        }

        return null;
    }
}
