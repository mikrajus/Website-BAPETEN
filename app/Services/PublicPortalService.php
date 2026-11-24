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

    public function resolveBahasaCode(string $locale): string
    {
        return $locale === 'en' ? self::BAHASA_EN : self::BAHASA_ID;
    }

    public function getVisitorStats(): array
    {
        try {
            $now = now();
            $today = DB::table('log')
                ->whereDate('created_at', $now->toDateString())
                ->count();
            $thisWeek = DB::table('log')
                ->whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()])
                ->count();
            $thisMonth = DB::table('log')
                ->whereYear('created_at', $now->year)
                ->whereMonth('created_at', $now->month)
                ->count();
            $thisYear = DB::table('log')
                ->whereYear('created_at', $now->year)
                ->count();
            $total = DB::table('log')->count();
        } catch (\Throwable $e) {
            $today = 0;
            $thisWeek = 0;
            $thisMonth = 0;
            $thisYear = 0;
            $total = 0;
        }

        return [
            'today' => $today,
            'week' => $thisWeek,
            'month' => $thisMonth,
            'year' => $thisYear,
            'total' => $total,
        ];
    }

    public function getActiveSliders(?int $limit = null): Collection
    {
        $query = Slider::where('is_active', 1)
            ->orderByDesc('id');

        if ($limit !== null && $limit > 0) {
            $query->take($limit);
        }

        return $query->get();
    }

    public function getLatestNews(string $locale, int $limit = 8): Collection
    {
        $bahasaCode = $this->resolveBahasaCode($locale);

        $posts = Post::with('kategori')
            ->where('bahasa', $bahasaCode)
            ->orderByDesc('id')
            ->take($limit)
            ->get();

        return $posts->isNotEmpty()
            ? $posts
            : Post::with('kategori')->orderByDesc('id')->take($limit)->get();
    }

    public function getPressReleases(string $locale, Collection $fallbackPosts, int $limit = 4): Collection
    {
        $bahasaCode = $this->resolveBahasaCode($locale);

        $pressReleases = Post::with('kategori')
            ->where('bahasa', $bahasaCode)
            ->where(function ($query) {
                $query->where('kategori_id', 8)
                    ->orWhere('judul', 'like', '%Siaran Pers%')
                    ->orWhere('judul', 'like', '%Press%')
                    ->orWhere('judul', 'like', '%Nuclear%')
                    ->orWhere('judul', 'like', '%Gempa%');
            })
            ->orderByDesc('id')
            ->take($limit)
            ->get();

        return $pressReleases->isNotEmpty()
            ? $pressReleases
            : $fallbackPosts->take($limit);
    }

    public function getPublicationCategories(string $locale): array
    {
        $isEn = $locale === 'en';

        return [
            'berita' => ['label' => $isEn ? 'News' : 'Berita', 'id' => 1, 'url' => route('public.publikasi', ['kategori' => 'berita'])],
            'siaran-pers' => ['label' => $isEn ? 'Press Release' : 'Siaran Pers', 'id' => 8, 'url' => route('public.publikasi', ['kategori' => 'siaran-pers'])],
            'pengumuman' => ['label' => $isEn ? 'Announcements' : 'Pengumuman', 'id' => 5, 'url' => route('public.publikasi', ['kategori' => 'pengumuman'])],
            'pojok-literasi' => ['label' => $isEn ? 'Literacy Corner' : 'Pojok Literasi', 'id' => 2, 'url' => route('public.publikasi', ['kategori' => 'pojok-literasi'])],
            'pojok-pltn' => ['label' => $isEn ? 'NPP Supervision Corner' : 'Pojok Pengawasan PLTN', 'id' => 3, 'url' => route('public.publikasi', ['kategori' => 'pojok-pltn'])],
        ];
    }

    public function getPaginatedPublications(
        string $locale,
        string $kategoriSlug,
        string $searchQuery = '',
        int $perPage = 10
    ): LengthAwarePaginator {
        $bahasaCode = $this->resolveBahasaCode($locale);

        $query = Post::with('kategori')
            ->where('bahasa', $bahasaCode)
            ->orderByDesc('id');

        if ($searchQuery !== '') {
            $query->where(function ($sub) use ($searchQuery) {
                $sub->where('judul', 'like', "%{$searchQuery}%")
                    ->orWhere('abstrak', 'like', "%{$searchQuery}%")
                    ->orWhere('konten', 'like', "%{$searchQuery}%");
            });
        } elseif ($kategoriSlug === 'siaran-pers' && $locale === 'id') {
            $query->where(function ($sub) {
                $sub->where('kategori_id', 8)->orWhere('judul', 'like', '%Siaran Pers%');
            });
        } elseif ($kategoriSlug === 'pengumuman' && $locale === 'id') {
            $query->where(function ($sub) {
                $sub->where('kategori_id', 5)->orWhere('judul', 'like', '%Pengumuman%');
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findPostBySlugOrId(string $slug, string $locale): Post
    {
        $post = Post::with('kategori')
            ->where('url', $slug)
            ->orWhere('id', is_numeric($slug) ? (int) $slug : -1)
            ->first();

        if (! $post) {
            $bahasaCode = $this->resolveBahasaCode($locale);
            $post = Post::with('kategori')
                ->where('bahasa', $bahasaCode)
                ->orderByDesc('id')
                ->firstOrFail();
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
        $bahasaCode = $this->resolveBahasaCode($locale);

        $related = Post::with('kategori')
            ->where('bahasa', $bahasaCode)
            ->where('id', '!=', $excludePostId)
            ->orderByDesc('id')
            ->take($limit)
            ->get();

        return $related->isNotEmpty()
            ? $related
            : Post::with('kategori')->where('id', '!=', $excludePostId)->orderByDesc('id')->take($limit)->get();
    }

    public function getPimpinanList(): Collection
    {
        $items = Pimpinan::with('unitKerjaRel')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return $items->sort(function (Pimpinan $a, Pimpinan $b): int {
            $kepalaCmp = ($b->isKepalaBapeten() ? 1 : 0) <=> ($a->isKepalaBapeten() ? 1 : 0);
            if ($kepalaCmp !== 0) {
                return $kepalaCmp;
            }

            $unitCmp = ($a->unitKerjaRel?->urutan ?? PHP_INT_MAX) <=> ($b->unitKerjaRel?->urutan ?? PHP_INT_MAX);
            if ($unitCmp !== 0) {
                return $unitCmp;
            }

            $unitIdCmp = ($a->unitKerjaRel?->id ?? PHP_INT_MAX) <=> ($b->unitKerjaRel?->id ?? PHP_INT_MAX);
            if ($unitIdCmp !== 0) {
                return $unitIdCmp;
            }

            return ((int) $a->urutan <=> (int) $b->urutan) ?: ((int) $a->id <=> (int) $b->id);
        })->values();
    }

    public function getUnitKerjaList(): Collection
    {
        return UnitKerja::with('pimpinan')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();
    }

    public function getOrgChartImageUrl(): string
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

        if ($post) {
            if (is_string($post->konten) && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $post->konten, $match)) {
                $src = html_entity_decode($match[1], ENT_QUOTES, 'UTF-8');
                $src = preg_replace('#^https?://(?:127\.0\.0\.1|localhost)(?::\d+)?/uploads/#i', '/uploads/', $src) ?? $src;

                return $src;
            }

            if (is_string($post->image_news) && $post->image_news !== '') {
                return $post->image_news_url;
            }
        }

        return asset('assets/img/struktur-organisasi.jpeg');
    }
}
