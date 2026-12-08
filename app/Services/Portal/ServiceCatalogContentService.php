<?php

namespace App\Services\Portal;

use App\Models\Menu;
use App\Models\Post;
use App\Support\PortalHtml;

/**
 * Mengelola katalog data konten untuk halaman Layanan Publik (/layanan-publik),
 * halaman I-CoNSEP (/i-consep), Syarat & Kondisi (/syarat-dan-kondisi), dan Kontak Kami (/kontak-kami).
 */
class ServiceCatalogContentService
{
    public function __construct(
        private readonly MenuPostResolver $resolver
    ) {}

    /**
     * Mengambil seluruh data menu pada halaman Layanan Publik (/layanan-publik) murni dari database.
     */
    public function getLayananData(): array
    {
        $panes = $this->buildAllExtraPanes();

        return [
            'tabs' => $this->layananTabs($panes),
            'extra_panes' => $panes,
        ];
    }

    /**
     * Daftar tab utama Layanan Publik berdasarkan menu aktif di database.
     */
    private function layananTabs(array $panes): array
    {
        $fallbackKeys = [
            'perizinan' => 'portal.layanan.tabs.perizinan',
            'inspeksi' => 'portal.layanan.tabs.inspeksi',
            'penunjukan' => 'portal.layanan.tabs.penunjukan',
            'pekerja-radiasi' => 'portal.layanan.tabs.pekerja_radiasi',
            'petugas-ibn' => 'portal.layanan.tabs.petugas_ibn',
            'sertifikasi' => 'portal.layanan.tabs.sertifikasi',
        ];

        $tabs = [];
        foreach ($fallbackKeys as $key => $langKey) {
            $paneTitle = trim((string) ($panes[$key]['title'] ?? ''));
            $tabs[$key] = [
                'label' => $paneTitle !== '' ? $paneTitle : __($langKey),
                'badge' => null,
            ];
        }

        return $tabs;
    }

    /**
     * Konten seluruh tab Layanan Publik (Perizinan #58/#59, Inspeksi #60, Penunjukan #62,
     * Pekerja Radiasi #63, Petugas IBN #199, dan Sertifikasi #201) murni dari database dalam satu batch query.
     */
    private function buildAllExtraPanes(): array
    {
        $parentConfig = [
            'perizinan' => ['id' => 58, 'extra_ids' => [59], 'include_parent_as_sub' => true],
            'inspeksi' => ['id' => 60, 'extra_ids' => [], 'include_parent_as_sub' => true],
            'penunjukan' => ['id' => 62, 'extra_ids' => [], 'include_parent_as_sub' => true],
            'pekerja-radiasi' => ['id' => 63, 'extra_ids' => [], 'include_parent_as_sub' => false],
            'petugas-ibn' => ['id' => 199, 'extra_ids' => [], 'include_parent_as_sub' => false],
            'sertifikasi' => ['id' => 201, 'extra_ids' => [], 'include_parent_as_sub' => false],
        ];

        $allLookupIds = [];
        foreach ($parentConfig as $cfg) {
            $allLookupIds[] = $cfg['id'];
            foreach ($cfg['extra_ids'] as $extraId) {
                $allLookupIds[] = $extraId;
            }
        }
        $allLookupIds = array_values(array_unique($allLookupIds));

        $menus = Menu::query()
            ->where(function ($q) use ($allLookupIds) {
                $q->whereIn('id', $allLookupIds)
                    ->orWhere(function ($sub) use ($allLookupIds) {
                        $sub->whereIn('parent', $allLookupIds)
                            ->where('is_active', 1);
                    });
            })
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $menusById = $menus->whereIn('id', $allLookupIds)->keyBy('id');
        $childrenByParent = $menus->whereIn('parent', $allLookupIds)->groupBy('parent');
        $postsByMenuId = $this->resolver->resolvePostsForMenus($menus);

        $panes = [];
        foreach ($parentConfig as $paneKey => $cfg) {
            $parentId = $cfg['id'];
            $parentMenu = $menusById->get($parentId);

            $childMenus = collect();
            foreach ($childrenByParent->get($parentId, collect()) as $child) {
                $childMenus->push($child);
            }
            foreach ($cfg['extra_ids'] as $extraId) {
                $extraMenu = $menusById->get($extraId);
                if ($extraMenu && (int) $extraMenu->is_active === 1) {
                    $childMenus->push($extraMenu);
                }
                foreach ($childrenByParent->get($extraId, collect()) as $extraChild) {
                    $childMenus->push($extraChild);
                }
            }

            $panes[$paneKey] = $this->formatDbMenuPane(
                $parentMenu,
                $childMenus->unique('id')->values(),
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
            $parentRawHtml = $parentPost?->localizedKonten() ?: $parentMenu->localizedContent();
            $parentHtml = PortalHtml::normalizeContentHtml($parentRawHtml);
            $parentExternalUrl = $this->resolveExternalRouteUrl((string) $parentMenu->route);

            if ($includeParentAsFirstSubIfHasPost || $parentHtml !== '' || $parentExternalUrl !== '') {
                $parentKey = 'menu-' . $parentMenu->id;
                $parentName = $parentMenu->localizedName();
                $parentLocalizedTitle = $parentPost?->localizedJudul() ?? '';
                $isParentEnBlank = app()->getLocale() === 'en' && trim($parentLocalizedTitle) === '' && trim(strip_tags((string) $parentRawHtml)) === '';
                $parentLabel = $parentLocalizedTitle !== '' ? $parentLocalizedTitle : $parentName;

                $subItems[$parentKey] = [
                    'key' => $parentKey,
                    'menu_id' => (int) $parentMenu->id,
                    'post_id' => $parentPost?->id,
                    'label' => $parentName !== '' ? $parentName : $parentLabel,
                    'title' => $isParentEnBlank ? '' : $parentLabel,
                    'route' => (string) $parentMenu->route,
                    'external_url' => $parentExternalUrl,
                    'summary' => $parentHtml !== '' ? $this->extractSummaryFromHtml($parentHtml) : '',
                    'content_html' => $parentHtml,
                ];
            }
        }

        foreach ($childMenus as $menu) {
            $post = $postsByMenuId[$menu->id] ?? null;
            $label = $menu->localizedName();
            $rawHtml = $post?->localizedKonten() ?: $menu->localizedContent();
            $localizedTitle = $post?->localizedJudul() ?? '';
            $isEnBlank = app()->getLocale() === 'en' && trim($localizedTitle) === '' && trim(strip_tags((string) $rawHtml)) === '';
            $title = $isEnBlank ? '' : ($localizedTitle !== '' ? $localizedTitle : $label);
            $contentHtml = PortalHtml::normalizeContentHtml($rawHtml);
            $externalUrl = $this->resolveExternalRouteUrl((string) $menu->route);
            $key = 'menu-' . $menu->id;
            $summary = $contentHtml !== '' ? $this->extractSummaryFromHtml($contentHtml) : '';

            $subItems[$key] = [
                'key' => $key,
                'menu_id' => (int) $menu->id,
                'post_id' => $post?->id,
                'label' => $label,
                'title' => $title,
                'route' => (string) $menu->route,
                'external_url' => $externalUrl,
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

        $parentTitle = $parentMenu ? $parentMenu->localizedName() : '';

        return [
            'title' => $parentTitle,
            'desc' => '',
            'default_sub' => array_key_first($subItems) ?? '',
            'sub_items' => $subItems,
            'cards' => $cards,
        ];
    }

    private function resolveExternalRouteUrl(string $route): string
    {
        $trimmed = trim($route);
        if ($trimmed === '' || $trimmed === '#') {
            return '';
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        if (preg_match('/^[a-z0-9.-]+\.[a-z]{2,}(?:\/.*)?$/i', $trimmed)) {
            return 'https://' . $trimmed;
        }

        return '';
    }

    private function extractSummaryFromHtml(string $html): string
    {
        foreach (PortalHtml::extractParagraphs($html) as $text) {
            if (mb_strlen($text) >= 40) {
                return $text;
            }
        }

        return PortalHtml::trimByWord(PortalHtml::plainText($html), 220);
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

        $postsByMenuId = $this->resolver->resolvePostsForMenus($childMenus);

        $tabs = [];
        $panes = [];

        foreach ($childMenus as $menu) {
            $post = $postsByMenuId[$menu->id] ?? null;
            $label = $menu->localizedName();
            $key = $this->resolveIconsepTabKey(trim(strip_tags((string) $menu->name)), (int) $menu->id);
            $rawHtml = $post?->localizedKonten() ?: $menu->localizedContent();
            $contentHtml = PortalHtml::normalizeContentHtml($rawHtml);

            $rawDate = $post?->tgl_tayang ?: $post?->created_at;
            $formattedDate = $rawDate
                ? \Carbon\Carbon::parse($rawDate)->locale(app()->getLocale())->translatedFormat('d F Y')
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
                'title' => $post?->localizedJudul() ?: $label,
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
     * Mengambil data halaman Kontak Kami (/kontak-kami) langsung dari database
     * (Menu Kontak Kami / Post #5586 url='kontak-kami') dan memetakan tabel HTML-nya ke kartu kontak.
     */
    public function getKontakData(): array
    {
        $menu = Menu::query()
            ->where(function ($q) {
                $q->where('route', 'like', '%kontak-kami%')
                    ->orWhereRaw('LOWER(TRIM(name)) = ?', ['kontak kami']);
            })
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->first();

        $post = Post::query()
            ->where(function ($q) use ($menu) {
                $q->where('url', 'kontak-kami')
                    ->orWhere('id', 5586);
                if ($menu) {
                    $q->orWhere('menu_id', $menu->id);
                }
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();

        $rawHtml = $post?->localizedKonten() ?: ($menu?->localizedContent() ?: '');
        $contentHtml = PortalHtml::normalizeContentHtml((string) $rawHtml);
        $cards = $this->parseKontakCardsFromHtml($contentHtml);
        $localizedTitle = $post?->localizedJudul() ?? '';
        $isEnBlank = app()->getLocale() === 'en' && trim($localizedTitle) === '' && trim(strip_tags((string) $rawHtml)) === '';

        return [
            'id' => $post?->id,
            'title' => $isEnBlank ? '' : ($localizedTitle !== '' ? $localizedTitle : ($menu ? $menu->localizedName() : __('portal.kontak.title'))),
            'content_html' => $contentHtml,
            'cards' => $cards,
        ];
    }

    /**
     * Mem-parsing tabel HTML dari Post #5586 (Kontak Kami) menjadi struktur kartu kontak (.k-card).
     *
     * @return array<int, array{icon: string, title: string, items: array<int, array{label: string, value: string, highlight?: bool}>}>
     */
    private function parseKontakCardsFromHtml(string $html): array
    {
        if (trim($html) === '' || ! str_contains(strtolower($html), '<tr')) {
            return [];
        }

        $cards = [];
        $currentCard = null;

        if (! preg_match_all('/<tr\b[^>]*>(.*?)<\/tr>/isu', $html, $trMatches)) {
            return [];
        }

        foreach ($trMatches[1] as $trInner) {
            if (! preg_match_all('/<t[dh]\b[^>]*>(.*?)<\/t[dh]>/isu', $trInner, $tdMatches)) {
                continue;
            }

            $cells = $tdMatches[1];
            if (count($cells) === 1 && preg_match('/<strong>(.*?)<\/strong>/isu', $cells[0], $strongMatch)) {
                $heading = $this->cleanHtmlCellText($strongMatch[1]);
                if ($heading === '') {
                    continue;
                }

                if ($currentCard !== null && ! empty($currentCard['items'])) {
                    $cards[] = $currentCard;
                }

                $currentCard = [
                    'icon' => $this->resolveKontakCardIcon($heading),
                    'title' => $heading,
                    'items' => [],
                ];
                continue;
            }

            if ($currentCard === null) {
                continue;
            }

            if (count($cells) >= 2) {
                $label = $this->cleanHtmlCellText($cells[0]);
                $value = $this->normalizeObfuscatedContactText($this->cleanHtmlCellText($cells[1]));
                if ($label !== '' || $value !== '') {
                    $currentCard['items'][] = [
                        'label' => $label,
                        'value' => $value,
                        'highlight' => str_contains(strtolower($label), 'kedaruratan') || str_contains(strtolower($value), '24 jam'),
                    ];
                }
            } elseif (count($cells) === 1) {
                $value = $this->normalizeObfuscatedContactText($this->cleanHtmlCellText($cells[0]));
                if ($value !== '') {
                    $currentCard['items'][] = [
                        'label' => '',
                        'value' => $value,
                        'highlight' => str_contains(strtolower($value), '24 jam'),
                    ];
                }
            }
        }

        if ($currentCard !== null && ! empty($currentCard['items'])) {
            $cards[] = $currentCard;
        }

        return $cards;
    }

    private function cleanHtmlCellText(string $cellHtml): string
    {
        $withBreaks = preg_replace('/<\/p>|<br\s*\/?>/i', ' | ', $cellHtml) ?? $cellHtml;
        $decoded = html_entity_decode(strip_tags($withBreaks), ENT_QUOTES, 'UTF-8');
        $normalized = preg_replace('/\s+/u', ' ', $decoded) ?? $decoded;
        $normalized = preg_replace('/(?:\s*\|\s*)+/', ' | ', $normalized) ?? $normalized;

        return trim($normalized, " \t\n\r\0\x0B|");
    }

    private function normalizeObfuscatedContactText(string $text): string
    {
        return str_ireplace(['[at]', '[dot]'], ['@', '.'], $text);
    }

    private function resolveKontakCardIcon(string $heading): string
    {
        $lower = strtolower($heading);

        return match (true) {
            str_contains($lower, 'perizinan') => 'fa-id-card-o',
            str_contains($lower, 'inspeksi') => 'fa-shield',
            str_contains($lower, 'keteknikan') || str_contains($lower, 'kesiapsiagaan') => 'fa-exclamation-triangle',
            str_contains($lower, 'pendidikan') || str_contains($lower, 'pelatihan') => 'fa-graduation-cap',
            str_contains($lower, 'bendahara') => 'fa-credit-card',
            str_contains($lower, 'kepegawaian') => 'fa-users',
            str_contains($lower, 'hubungan masyarakat') || str_contains($lower, 'komunikasi') => 'fa-comments-o',
            str_contains($lower, 'alamat') => 'fa-map-marker',
            default => 'fa-building',
        };
    }

    /**
     * Mengambil data halaman Syarat dan Kondisi (/syarat-dan-kondisi) dari database jika tersedia.
     */
    public function getSyaratData(): array
    {
        $menu = Menu::query()
            ->where(function ($q) {
                $q->where('route', 'like', '%syarat%')
                    ->orWhereRaw('LOWER(TRIM(name)) LIKE ?', ['%syarat%']);
            })
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->first();

        $post = Post::query()
            ->where(function ($q) use ($menu) {
                $q->where('url', 'syarat-dan-kondisi')
                    ->orWhere('url', 'like', 'syarat-dan-kondisi-%');
                if ($menu) {
                    $q->orWhere('menu_id', $menu->id);
                }
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();

        $rawHtml = $post?->localizedKonten() ?: ($menu?->localizedContent() ?: '');
        $contentHtml = PortalHtml::normalizeContentHtml((string) $rawHtml);
        $localizedTitle = $post?->localizedJudul() ?? '';
        $isEnBlank = app()->getLocale() === 'en' && trim($localizedTitle) === '' && trim(strip_tags((string) $rawHtml)) === '';

        return [
            'id' => $post?->id,
            'title' => $isEnBlank ? '' : ($localizedTitle !== '' ? $localizedTitle : ($menu ? $menu->localizedName() : __('portal.syarat.title'))),
            'content_html' => $contentHtml,
        ];
    }
}
