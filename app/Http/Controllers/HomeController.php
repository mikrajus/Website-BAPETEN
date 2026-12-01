<?php

namespace App\Http\Controllers;

use App\Services\Portal\HeaderNavigationService;
use App\Services\Portal\HomeContentService;
use App\Services\Portal\ProfileContentService;
use App\Services\Portal\ServiceCatalogContentService;
use App\Services\PublicPortalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as ViewContract;

class HomeController extends Controller
{
    public function __construct(
        private readonly PublicPortalService $portalService,
        private readonly HomeContentService $homeContent,
        private readonly ProfileContentService $profileContent,
        private readonly ServiceCatalogContentService $catalogContent,
        private readonly HeaderNavigationService $headerNav
    ) {}

    private function currentLocale(Request $request): string
    {
        if ($request->has('lang')) {
            $requested = strtolower((string) $request->query('lang'));
            if (in_array($requested, ['id', 'en'], true)) {
                session(['public_locale' => $requested]);
            }
        }

        $locale = (string) session('public_locale', App::getLocale() ?: 'id');
        if (! in_array($locale, ['id', 'en'], true)) {
            $locale = 'id';
        }

        View::share('locale', $locale);
        View::share('isEn', $locale === 'en');

        return $locale;
    }

    public function switchLang(string $locale): RedirectResponse
    {
        $normalized = strtolower($locale) === 'en' ? 'en' : 'id';
        session(['public_locale' => $normalized]);

        return redirect()->back();
    }

    public function index(Request $request): ViewContract
    {
        $locale = $this->currentLocale($request);

        $sliders = $this->portalService->getActiveSliders();
        $beritaTerbaru = $this->portalService->getLatestNews($locale, 8);
        $siaranPersList = $this->portalService->getPressReleases($locale, 4);

        return view('home', [
            'sliders' => $sliders,
            'serviceCards' => $this->homeContent->getServiceCards($locale),
            'strategic' => $this->homeContent->getStrategicInformation($locale, $siaranPersList, $beritaTerbaru),
            'shortcuts' => $this->homeContent->getShortcuts($locale),
        ]);
    }

    public function profil(Request $request): ViewContract
    {
        $locale = $this->currentLocale($request);
        $profilData = $this->profileContent->getProfilData();

        $tab = (string) $request->query('tab', 'tentang');
        if (! isset($profilData['tabs'][$tab])) {
            $tab = 'tentang';
        }

        $pillItems = $this->headerNav->getPagePillItems(
            'profil',
            $locale,
            'tab',
            array_keys($profilData['tabs'])
        );

        return view('public.profil', [
            'tab' => $tab,
            'sub' => (string) $request->query('sub', 'sejarah'),
            'profilData' => $profilData,
            'pillItems' => $pillItems,
            'pimpinanList' => $this->portalService->getPimpinanList(),
            'unitKerjaList' => $this->portalService->getUnitKerjaList(),
            'orgChartImageUrl' => $this->portalService->getOrgChartImageUrl(),
        ]);
    }

    public function layanan(Request $request): ViewContract
    {
        $locale = $this->currentLocale($request);
        $layananData = $this->catalogContent->getLayananData();
        $tab = (string) $request->query('tab', 'perizinan');
        if (! isset($layananData['tabs'][$tab])) {
            $tab = 'perizinan';
        }

        $pillItems = $this->headerNav->getPagePillItems(
            'layanan',
            $locale,
            'tab',
            array_keys($layananData['tabs'])
        );

        return view('public.layanan', [
            'tab' => $tab,
            'sub' => (string) $request->query('sub', 'frzr'),
            'layananData' => $layananData,
            'pillItems' => $pillItems,
        ]);
    }

    public function publikasi(Request $request): ViewContract
    {
        $locale = $this->currentLocale($request);
        $kategoriMap = $this->portalService->getPublicationCategories($locale);

        $kategoriSlug = (string) $request->query('kategori', 'berita');
        if (! isset($kategoriMap[$kategoriSlug])) {
            $kategoriSlug = (string) (array_key_first($kategoriMap) ?? 'berita');
        }

        $activeKategori = $kategoriMap[$kategoriSlug] ?? [
            'label' => $locale === 'en' ? 'Publications' : 'Publikasi',
            'id' => null,
            'url' => route('public.publikasi'),
        ];

        $pillItems = $this->headerNav->getPagePillItems(
            'publikasi',
            $locale,
            'kategori',
            array_keys($kategoriMap)
        );

        $q = trim((string) $request->query('q', ''));

        return view('public.publikasi', [
            'kategoriSlug' => $kategoriSlug,
            'kategoriMap' => $kategoriMap,
            'pillItems' => $pillItems,
            'activeKategori' => $activeKategori,
            'q' => $q,
            'posts' => $this->portalService->getPaginatedPublications($locale, $kategoriSlug, $q, 10),
        ]);
    }

    public function beritaDetail(Request $request, string $slug): ViewContract
    {
        $locale = $this->currentLocale($request);
        $post = $this->portalService->findPostBySlugOrId($slug, $locale);
        $this->portalService->incrementPostViews((int) $post->id);

        return view('public.berita-detail', [
            'post' => $post,
            'beritaLainnya' => $this->portalService->getRelatedPosts((int) $post->id, $locale, 4),
        ]);
    }

    public function iconsep(Request $request): ViewContract
    {
        $locale = $this->currentLocale($request);
        $iconsepData = $this->catalogContent->getIconsepData();

        $tab = (string) $request->query('tab', $iconsepData['default_tab'] ?? 'background');
        if (! isset($iconsepData['tabs'][$tab])) {
            $tab = (string) ($iconsepData['default_tab'] ?? array_key_first($iconsepData['tabs'] ?? []) ?? '');
        }

        return view('public.iconsep', [
            'tab' => $tab,
            'sliders' => $this->portalService->getActiveSliders(),
            'iconsepData' => $iconsepData,
            'beritaLainnya' => $this->portalService->getIconsepNews($locale, 4),
        ]);
    }

    public function syarat(Request $request): ViewContract
    {
        $this->currentLocale($request);

        return view('public.syarat', [
            'syaratData' => $this->catalogContent->getSyaratData(),
        ]);
    }

    public function kontak(Request $request): ViewContract
    {
        $this->currentLocale($request);

        return view('public.kontak', [
            'kontakData' => $this->catalogContent->getKontakData(),
        ]);
    }
}
