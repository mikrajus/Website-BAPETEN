<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesPublicLocale;
use App\Services\Portal\HeaderNavigationService;
use App\Services\PublicPortalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use ResolvesPublicLocale;

    public function __construct(
        private readonly PublicPortalService $portalService,
        private readonly HeaderNavigationService $headerNav
    ) {}

    public function index(Request $request): View
    {
        $locale = $this->currentLocale($request);
        $kategoriMap = $this->portalService->getPublicationCategories($locale);

        $kategoriSlug = $this->safeQueryString($request, 'kategori', 'berita');
        if (! isset($kategoriMap[$kategoriSlug])) {
            $kategoriSlug = (string) (array_key_first($kategoriMap) ?? 'berita');
        }

        $activeKategori = $kategoriMap[$kategoriSlug] ?? [
            'label' => __('portal.nav.publications'),
            'id' => null,
            'url' => route('public.publikasi'),
        ];

        $pillItems = $this->headerNav->getPagePillItems(
            'publikasi',
            $locale,
            'kategori',
            array_keys($kategoriMap)
        );

        $q = $this->safeQueryString($request, 'q');

        return view('pages.berita.index', [
            'kategoriSlug' => $kategoriSlug,
            'kategoriMap' => $kategoriMap,
            'pillItems' => $pillItems,
            'activeKategori' => $activeKategori,
            'q' => $q,
            'posts' => $this->portalService->getPaginatedPublications($locale, $kategoriSlug, $q, 10),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $locale = $this->currentLocale($request);
        $post = $this->portalService->findPostBySlugOrId($slug, $locale);
        $this->portalService->incrementPostViews((int) $post->id);

        return view('pages.berita.show', [
            'post' => $post,
            'beritaLainnya' => $this->portalService->getRelatedPosts((int) $post->id, $locale, 4),
        ]);
    }
}
