<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesPublicLocale;
use App\Services\Portal\HeaderNavigationService;
use App\Services\Portal\HomeContentService;
use App\Services\Portal\ProfileContentService;
use App\Services\Portal\ServiceCatalogContentService;
use App\Services\PublicPortalService;
use App\Support\PortalHtml;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    use ResolvesPublicLocale;

    public function __construct(
        private readonly PublicPortalService $portalService,
        private readonly HomeContentService $homeContent,
        private readonly ProfileContentService $profileContent,
        private readonly ServiceCatalogContentService $catalogContent,
        private readonly HeaderNavigationService $headerNav
    ) {}

    public function index(Request $request): View
    {
        $locale = $this->currentLocale($request);

        $sliders = $this->portalService->getActiveSliders(null, $locale);
        $beritaTerbaru = $this->portalService->getLatestNews($locale, 8);
        $siaranPersList = $this->portalService->getPressReleases($locale, 4);

        return view('pages.home', [
            'sliders' => $sliders,
            'serviceCards' => $this->homeContent->getServiceCards($locale),
            'strategic' => $this->homeContent->getStrategicInformation($locale, $siaranPersList, $beritaTerbaru),
            'shortcuts' => $this->homeContent->getShortcuts($locale),
        ]);
    }

    public function profil(Request $request): View
    {
        $locale = $this->currentLocale($request);
        $profilData = $this->profileContent->getProfilData();

        $tab = $this->safeQueryString($request, 'tab', 'tentang');
        if (! isset($profilData['tabs'][$tab])) {
            $tab = 'tentang';
        }

        $pillItems = $this->headerNav->getPagePillItems(
            'profil',
            $locale,
            'tab',
            array_keys($profilData['tabs'])
        );

        $orgChartUrl = PortalHtml::extractFirstSafeImageUrl((string) ($profilData['struktur']['content_html'] ?? ''));

        return view('pages.profil', [
            'tab' => $tab,
            'sub' => $this->safeQueryString($request, 'sub', 'sejarah'),
            'profilData' => $profilData,
            'pillItems' => $pillItems,
            'pimpinanList' => $this->portalService->getPimpinanList($locale),
            'unitKerjaList' => $this->portalService->getUnitKerjaList($locale),
            'orgChartImageUrl' => $orgChartUrl !== '' ? $orgChartUrl : null,
        ]);
    }

    public function layanan(Request $request): View
    {
        $locale = $this->currentLocale($request);
        $layananData = $this->catalogContent->getLayananData();
        $tab = $this->safeQueryString($request, 'tab', 'perizinan');
        if (! isset($layananData['tabs'][$tab])) {
            $tab = 'perizinan';
        }

        $pillItems = $this->headerNav->getPagePillItems(
            'layanan',
            $locale,
            'tab',
            array_keys($layananData['tabs'])
        );

        return view('pages.layanan', [
            'tab' => $tab,
            'sub' => $this->safeQueryString($request, 'sub', ''),
            'layananData' => $layananData,
            'pillItems' => $pillItems,
        ]);
    }

    public function iconsep(Request $request): View
    {
        $locale = $this->currentLocale($request);
        $iconsepData = $this->catalogContent->getIconsepData();

        $tab = $this->safeQueryString($request, 'tab', (string) ($iconsepData['default_tab'] ?? 'background'));
        if (! isset($iconsepData['tabs'][$tab])) {
            $tab = (string) ($iconsepData['default_tab'] ?? array_key_first($iconsepData['tabs'] ?? []) ?? '');
        }

        return view('pages.iconsep', [
            'tab' => $tab,
            'sliders' => $this->portalService->getActiveSliders(null, $locale),
            'iconsepData' => $iconsepData,
            'beritaLainnya' => $this->portalService->getIconsepNews($locale, 4),
        ]);
    }

    public function syarat(Request $request): View
    {
        $this->currentLocale($request);

        return view('pages.syarat', [
            'syaratData' => $this->catalogContent->getSyaratData(),
        ]);
    }

    public function kontak(Request $request): View
    {
        $this->currentLocale($request);

        return view('pages.kontak', [
            'kontakData' => $this->catalogContent->getKontakData(),
        ]);
    }
}
