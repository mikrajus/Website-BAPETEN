<?php

namespace App\Services;

use App\Models\DafDocumentGroup;
use App\Models\Galeri;
use App\Models\Post;
use App\Models\PostKategori;
use App\Models\Slider;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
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
            $today = DB::table('log')
                ->whereDate('created_at', now()->toDateString())
                ->count();
            $thisMonth = DB::table('log')
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count();
            $total = DB::table('log')->count();
        } catch (\Throwable $e) {
            $today = 0;
            $thisMonth = 0;
            $total = 0;
        }

        return [
            'today' => max(12, $today),
            'month' => max(340, $thisMonth),
            'total' => $total,
        ];
    }

    public function getActiveSliders(int $limit = 3): Collection
    {
        return Slider::where('is_active', 1)
            ->orderByDesc('id')
            ->take($limit)
            ->get();
    }

    public function getLatestNews(string $locale, int $limit = 8): Collection
    {
        $bahasaCode = $this->resolveBahasaCode($locale);

        $posts = Post::with('kategori')
            ->where('bahasa', $bahasaCode)
            ->orderByDesc('id')
            ->take($limit)
            ->get();

        if ($posts->isEmpty()) {
            return Post::with('kategori')
                ->orderByDesc('id')
                ->take($limit)
                ->get();
        }

        return $posts;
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
            'berita' => ['label' => $isEn ? 'News' : 'Berita', 'id' => 1],
            'siaran-pers' => ['label' => $isEn ? 'Press Release' : 'Siaran Pers', 'id' => 8],
            'pengumuman' => ['label' => $isEn ? 'Announcements' : 'Pengumuman', 'id' => 5],
            'pojok-literasi' => ['label' => $isEn ? 'Literacy Corner' : 'Pojok Literasi', 'id' => 2],
            'pojok-pltn' => ['label' => $isEn ? 'NPP Supervision Corner' : 'Pojok Pengawasan PLTN', 'id' => 3],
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
                $sub->where('kategori_id', 8)
                    ->orWhere('judul', 'like', '%Siaran Pers%');
            });
        } elseif ($kategoriSlug === 'pengumuman' && $locale === 'id') {
            $query->where(function ($sub) {
                $sub->where('kategori_id', 5)
                    ->orWhere('judul', 'like', '%Pengumuman%');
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
            // Ignore read-only / transient DB errors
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

        if ($related->isEmpty()) {
            return Post::with('kategori')
                ->where('id', '!=', $excludePostId)
                ->orderByDesc('id')
                ->take($limit)
                ->get();
        }

        return $related;
    }

    public function getCategories(int $limit = 10): Collection
    {
        return PostKategori::take($limit)->get();
    }

    public function getGalleries(int $limit = 4): Collection
    {
        return Galeri::with('files')->orderByDesc('id')->take($limit)->get();
    }

    public function getDocumentGroups(int $limit = 6): Collection
    {
        return DafDocumentGroup::take($limit)->get();
    }
}

