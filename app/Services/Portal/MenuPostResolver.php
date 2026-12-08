<?php

namespace App\Services\Portal;

use App\Models\Menu;
use App\Models\Post;
use App\Support\PortalHtml;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Batch resolver terpusat untuk memetakan record `menu` ke `post` tanpa N+1 query.
 */
class MenuPostResolver
{
    /**
     * Memuat seluruh menu utama profil, sub-menu aktif, dan post terkait hanya dalam 2 batch query.
     *
     * @param  array<int, list<string>>  $menuAliasesById  Map [defaultMenuId => [alias1, alias2]]
     * @param  list<int>  $childParentIds  Daftar parent ID yang sub-menu aktifnya ikut dimuat
     * @return array{
     *     menusByDefaultId: array<int, ?Menu>,
     *     childrenByParent: Collection<int, Collection<int, Menu>>,
     *     postsByMenuId: array<int, Post>
     * }
     */
    public function loadBatchTree(array $menuAliasesById, array $childParentIds = []): array
    {
        $defaultIds = array_keys($menuAliasesById);
        $allAliases = [];
        foreach ($menuAliasesById as $aliases) {
            foreach ($aliases as $alias) {
                $lower = strtolower(trim($alias));
                if ($lower !== '') {
                    $allAliases[] = $lower;
                }
            }
        }
        $allAliases = array_values(array_unique($allAliases));

        $menus = Menu::query()
            ->where(function ($q) use ($defaultIds, $childParentIds, $allAliases) {
                if (! empty($defaultIds)) {
                    $q->whereIn('id', $defaultIds);
                }
                if (! empty($childParentIds)) {
                    $q->orWhere(function ($sub) use ($childParentIds) {
                        $sub->whereIn('parent', $childParentIds)
                            ->where('is_active', 1);
                    });
                }
                if (! empty($allAliases)) {
                    $q->orWhere(function ($sub) use ($allAliases) {
                        $sub->where('type', '2')
                            ->whereIn(DB::raw('LOWER(TRIM(name))'), $allAliases);
                    });
                }
            })
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $menusById = $menus->keyBy('id');
        $menusByDefaultId = [];
        $resolvedParentMap = [];

        foreach ($menuAliasesById as $defaultId => $aliases) {
            $found = $menusById->get($defaultId);
            if (! $found && ! empty($aliases)) {
                $lowerSet = array_map(static fn (string $a): string => strtolower(trim($a)), $aliases);
                $found = $menus
                    ->filter(static fn (Menu $m): bool => (string) $m->type === '2'
                        && in_array(strtolower(trim((string) $m->name)), $lowerSet, true))
                    ->sortByDesc(static fn (Menu $m): array => [(int) $m->is_active, (int) $m->id])
                    ->first();
            }
            $menusByDefaultId[$defaultId] = $found;
            if ($found && (int) $found->id !== $defaultId && in_array($defaultId, $childParentIds, true)) {
                $resolvedParentMap[$defaultId] = (int) $found->id;
            }
        }

        // Jika menu berganti ID lewat pencocokan alias, ambil child dari ID baru tersebut
        if (! empty($resolvedParentMap)) {
            $extraParents = array_values(array_diff($resolvedParentMap, $childParentIds));
            if (! empty($extraParents)) {
                $extraChildren = Menu::query()
                    ->whereIn('parent', $extraParents)
                    ->where('is_active', 1)
                    ->orderBy('order')
                    ->orderBy('id')
                    ->get();
                $menus = $menus->concat($extraChildren)->unique('id')->values();
            }
        }

        $childrenByParent = $menus
            ->filter(static fn (Menu $m): bool => (int) $m->is_active === 1 && ! empty($m->parent))
            ->groupBy(static fn (Menu $m): int => (int) $m->parent);

        $postsByMenuId = $this->resolvePostsForMenus($menus);

        return [
            'menusByDefaultId' => $menusByDefaultId,
            'childrenByParent' => $childrenByParent,
            'postsByMenuId' => $postsByMenuId,
        ];
    }

    /**
     * Mengambil Post terkait untuk sekumpulan Menu sekaligus dalam 1 query.
     *
     * @param  Collection<int, Menu>  $menus
     * @return array<int, Post>
     */
    public function resolvePostsForMenus(Collection $menus): array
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
            $extracted = $this->extractSlugOrId($menu->route);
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
                    $q->orWhereIn('url', array_values(array_unique($slugs)));
                }
                if (! empty($postIds)) {
                    $q->orWhereIn('id', array_values(array_unique($postIds)));
                }
                if (! empty($menuIds)) {
                    $q->orWhere(function ($sub) use ($menuIds) {
                        $sub->whereIn('menu_id', array_values(array_unique($menuIds)))
                            ->where('status_id', 1);
                    });
                }
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $postsBySlug = [];
        $postsById = [];
        $postsByMenu = [];

        foreach ($posts as $post) {
            if (! isset($postsById[$post->id])) {
                $postsById[$post->id] = $post;
            }
            if (! empty($post->url) && ! isset($postsBySlug[$post->url])) {
                $postsBySlug[$post->url] = $post;
            }
            if (! empty($post->menu_id) && (int) $post->status_id === 1 && ! isset($postsByMenu[$post->menu_id])) {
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

    /**
     * Resolusi 1 menu tunggal beserta post-nya (kompatibilitas pemanggilan satuan).
     *
     * @param  list<string>  $aliases
     */
    public function resolveSingle(int $defaultMenuId, array $aliases = []): array
    {
        $batch = $this->loadBatchTree([$defaultMenuId => $aliases]);
        $menu = $batch['menusByDefaultId'][$defaultMenuId] ?? null;
        $post = $menu ? ($batch['postsByMenuId'][$menu->id] ?? null) : null;

        return $this->formatSection($menu, $post, $defaultMenuId);
    }

    /**
     * Membentuk struktur array standar seksi konten dari pasangan Menu & Post.
     */
    public function formatSection(?Menu $menu, ?Post $post, int $defaultMenuId): array
    {
        $rawHtml = $post?->localizedKonten() ?: ($menu?->localizedContent() ?: '');
        $localizedTitle = $post?->localizedJudul() ?? '';
        $isEnBlank = app()->getLocale() === 'en'
            && trim($localizedTitle) === ''
            && trim(strip_tags((string) $rawHtml)) === '';

        return [
            'id' => $post?->id,
            'menu_id' => $menu?->id ?? $defaultMenuId,
            'menu_route' => $menu?->route ?? '',
            'title' => $isEnBlank ? '' : ($localizedTitle !== '' ? $localizedTitle : ($menu ? $menu->localizedName() : '')),
            'slug' => $post?->url ?? '',
            'thumbnail_url' => ! empty($post?->thumbnail) ? $post->thumbnail_url : null,
            'image_news_url' => ! empty($post?->image_news) ? $post->image_news_url : null,
            'content_html' => PortalHtml::normalizeContentHtml((string) $rawHtml),
            'updated_at' => $post?->updated_at,
        ];
    }

    /**
     * Mengekstrak slug atau ID post dari string `menu.route`.
     *
     * @return ?array{id: ?int, slug: string}
     */
    public function extractSlugOrId(?string $route): ?array
    {
        $trimmed = trim((string) $route);
        if ($trimmed === '' || $trimmed === '#' || str_starts_with($trimmed, '/profil')) {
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

        if (! str_contains($trimmed, '/') && ! str_starts_with($trimmed, 'http')) {
            return [
                'id' => is_numeric($trimmed) ? (int) $trimmed : null,
                'slug' => $trimmed,
            ];
        }

        return null;
    }
}
