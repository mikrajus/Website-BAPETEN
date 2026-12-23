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
     * (Menu Kontak Kami / Post #5586 url='kontak-kami') dan memetakannya ke blok kantor + daftar unit layanan.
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

        $locale = app()->getLocale();
        $rawHtml = $post?->localizedKonten() ?: ($menu?->localizedContent() ?: '');
        $contentHtml = PortalHtml::normalizeContentHtml((string) $rawHtml);
        $localizedTitle = $post?->localizedJudul() ?? '';
        $isEnBlank = $locale === 'en' && trim($localizedTitle) === '' && trim(strip_tags((string) $rawHtml)) === '';

        $parsed = $isEnBlank
            ? ['office' => null, 'sections' => []]
            : $this->parseKontakStructured($contentHtml);

        $mapQuery = 'Badan Pengawas Tenaga Nuklir BAPETEN';
        if (! empty($parsed['office']['raw_address'])) {
            $mapQuery .= ', ' . $parsed['office']['raw_address'];
        }

        $breadcrumbLabel = $localizedTitle !== ''
            ? $localizedTitle
            : ($menu && $menu->localizedName() !== '' ? $menu->localizedName() : __('portal.kontak.title'));

        return [
            'id' => $post?->id,
            'is_blank' => $isEnBlank,
            'breadcrumb' => $breadcrumbLabel,
            'title' => $isEnBlank ? '' : $breadcrumbLabel,
            'banner_url' => $this->resolveKontakBannerUrl($post),
            'map_embed_url' => 'https://maps.google.com/maps?q=' . rawurlencode($mapQuery) . '&hl=' . ($locale === 'en' ? 'en' : 'id') . '&z=15&output=embed',
            'office' => $parsed['office'],
            'sections' => $parsed['sections'],
            'content_html' => $contentHtml,
        ];
    }

    private function resolveKontakBannerUrl(?Post $post): ?string
    {
        foreach (['gedung-bapeten.jpg', 'gedung-bapeten.jpeg', 'gedung-bapeten.png', 'gedung-bapeten.webp'] as $candidate) {
            if (is_file(public_path('assets/img/' . $candidate))) {
                return asset('assets/img/' . $candidate);
            }
        }

        if (! empty($post?->image_news)) {
            return $post->image_news_url;
        }

        if (! empty($post?->thumbnail)) {
            return $post->thumbnail_url;
        }

        return null;
    }

    /**
     * Mem-parsing HTML Kontak Kami (baik format `<table>` maupun Heading/Bold + Paragraf)
     * menjadi blok alamat kantor (`office`) dan daftar kontak unit layanan (`sections`).
     *
     * @return array{
     *     office: ?array{title: string, raw_address: string, address_lines: list<string>, channels: list<array{type: string, icon: string, badge_class: string, value: string, href: ?string}>},
     *     sections: list<array{title: string, channels: list<array{type: string, icon: string, badge_class: string, value: string, href: ?string}>}>
     * }
     */
    private function parseKontakStructured(string $html): array
    {
        if (trim($html) === '') {
            return ['office' => null, 'sections' => []];
        }

        $sections = [];
        $office = null;

        if (str_contains(strtolower($html), '<tr') && preg_match_all('/<tr\b[^>]*>(.*?)<\/tr>/isu', $html, $trMatches)) {
            $currentGroupTitle = '';
            $currentIsOffice = false;

            foreach ($trMatches[1] as $trInner) {
                if (! preg_match_all('/<t[dh]\b[^>]*>(.*?)<\/t[dh]>/isu', $trInner, $tdMatches)) {
                    continue;
                }

                $cells = $tdMatches[1];
                if (count($cells) === 1 && preg_match('/^\s*<(?:strong|b)\b[^>]*>(.*?)<\/(?:strong|b)>\s*$/isu', trim($cells[0]), $strongMatch)) {
                    $heading = PortalHtml::plainText($strongMatch[1]);
                    if ($heading === '') {
                        continue;
                    }
                    $currentGroupTitle = $heading;
                    $currentIsOffice = $this->isOfficeHeading($heading);
                    continue;
                }

                if ($currentGroupTitle === '') {
                    continue;
                }

                if ($currentIsOffice) {
                    $rawCell = count($cells) >= 2 ? ($cells[0] . ' ' . $cells[1]) : $cells[0];
                    $office = $this->buildOfficeBlock($currentGroupTitle, $rawCell);
                    continue;
                }

                if (count($cells) >= 2) {
                    $subTitle = PortalHtml::plainText($cells[0]);
                    $channels = $this->parseContactChannels($cells[1]);
                    if ($subTitle !== '' && ! empty($channels)) {
                        $sections[] = [
                            'title' => $subTitle,
                            'channels' => $channels,
                        ];
                    }
                } elseif (count($cells) === 1) {
                    $channels = $this->parseContactChannels($cells[0]);
                    if (! empty($channels)) {
                        $sections[] = [
                            'title' => $currentGroupTitle,
                            'channels' => $channels,
                        ];
                    }
                }
            }
        } else {
            $loaded = PortalHtml::loadDomRoot($html);
            if ($loaded !== null) {
                $currentTitle = '';
                $currentIsOffice = false;
                $officeChunks = [];

                foreach ($loaded['root']->childNodes as $node) {
                    if (! $node instanceof \DOMElement) {
                        continue;
                    }
                    $tag = strtolower($node->nodeName);
                    $inner = PortalHtml::innerHtml($node, $loaded['dom']);
                    $plain = PortalHtml::plainText($inner);
                    if ($plain === '') {
                        continue;
                    }

                    $isBoldHeading = $tag === 'p'
                        && $node->getElementsByTagName('strong')->length > 0
                        && PortalHtml::plainText($node->getElementsByTagName('strong')->item(0)->textContent ?? '') === $plain;

                    if (in_array($tag, ['h1', 'h2', 'h3', 'h4'], true) || $isBoldHeading) {
                        if ($currentIsOffice && ! empty($officeChunks)) {
                            $office = $this->buildOfficeBlock($currentTitle, implode('<br>', $officeChunks));
                            $officeChunks = [];
                        }
                        $currentTitle = $plain;
                        $currentIsOffice = $this->isOfficeHeading($plain);
                        continue;
                    }

                    if ($currentTitle === '') {
                        continue;
                    }

                    if ($currentIsOffice) {
                        $officeChunks[] = $inner;
                    } else {
                        $channels = $this->parseContactChannels($inner);
                        if (! empty($channels)) {
                            $sections[] = [
                                'title' => $currentTitle,
                                'channels' => $channels,
                            ];
                        }
                    }
                }

                if ($currentIsOffice && ! empty($officeChunks)) {
                    $office = $this->buildOfficeBlock($currentTitle, implode('<br>', $officeChunks));
                }
            }
        }

        // Jika blok Alamat di DB belum menuliskan email sendiri, lengkapi dengan email resmi umum (info@...) yang ada di post yang sama
        if ($office !== null && empty($office['channels'])) {
            foreach ($sections as $sec) {
                foreach ($sec['channels'] as $ch) {
                    if ($ch['type'] === 'email' && str_starts_with(strtolower($ch['value']), 'info@')) {
                        $office['channels'][] = $ch;
                        break 2;
                    }
                }
            }
        }

        return [
            'office' => $office,
            'sections' => $sections,
        ];
    }

    private function isOfficeHeading(string $heading): bool
    {
        $lower = strtolower($heading);

        return str_contains($lower, 'alamat')
            || str_contains($lower, 'kantor')
            || str_contains($lower, 'address')
            || str_contains($lower, 'headquarter')
            || str_contains($lower, 'office');
    }

    private function buildOfficeBlock(string $rawHeading, string $cellHtml): array
    {
        $channels = $this->parseContactChannels($cellHtml);
        $strippedForAddress = preg_replace('/(?:Email|E-mail|Tel(?:p|epon)?|Fax)\s*:[^;|<\n]+/iu', '', $this->normalizeObfuscatedContactText($cellHtml)) ?? $cellHtml;
        $withNewlines = preg_replace('/<\/p>|<br\s*\/?>/i', "\n", $strippedForAddress) ?? $strippedForAddress;
        $plainAddress = trim(preg_replace('/[ \t]+/u', ' ', html_entity_decode(strip_tags($withNewlines), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');

        $lines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $plainAddress) ?: [])));
        if (count($lines) === 1 && str_contains($lines[0], ',')) {
            // Rapikan baris alamat satu baris menjadi baris bertingkat seperti mockup
            [$street, $rest] = array_map('trim', explode(',', $lines[0], 2));
            $lines = [$street . ','];
            if (preg_match('/^(.*?\b\d{5})\s+(.+)$/u', $rest, $pm)) {
                $lines[] = trim($pm[1]);
                $lines[] = trim($pm[2]);
            } elseif ($rest !== '') {
                $lines[] = $rest;
            }
        }

        $headingLower = strtolower($rawHeading);
        $displayTitle = str_contains($headingLower, 'alamat') || str_contains($headingLower, 'address')
            ? __('portal.kontak.office_heading')
            : $rawHeading;

        return [
            'title' => $displayTitle,
            'raw_address' => str_replace("\n", ', ', $plainAddress),
            'address_lines' => $lines,
            'channels' => $channels,
        ];
    }

    /**
     * Memecah sel teks kontak menjadi daftar chip saluran (telepon/WA hijau, email biru).
     *
     * @return list<array{type: string, icon: string, badge_class: string, value: string, href: ?string}>
     */
    private function parseContactChannels(string $cellHtml): array
    {
        $normalized = $this->normalizeObfuscatedContactText($cellHtml);
        $delimited = preg_replace('/<\/p>|<br\s*\/?>|[;|]/i', "\n", $normalized) ?? $normalized;
        $rawSegments = preg_split('/\r?\n/', $delimited) ?: [];

        $channels = [];
        foreach ($rawSegments as $rawSeg) {
            $seg = PortalHtml::plainText($rawSeg);
            $seg = trim($seg, " \t\n\r\0\x0B;,-");
            if ($seg === '') {
                continue;
            }

            if (preg_match('/([A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,})/i', $seg, $em)) {
                $email = strtolower($em[1]);
                $channels[] = [
                    'type' => 'email',
                    'icon' => 'fa-envelope-o',
                    'badge_class' => 'is-email',
                    'value' => $email,
                    'href' => 'mailto:' . $email,
                ];
                continue;
            }

            if (preg_match('/^fax\s*:?\s*(.+)$/iu', $seg, $fm)) {
                $faxVal = trim($fm[1]);
                if ($faxVal !== '') {
                    $channels[] = [
                        'type' => 'fax',
                        'icon' => 'fa-fax',
                        'badge_class' => 'is-phone',
                        'value' => 'Fax: ' . $faxVal,
                        'href' => null,
                    ];
                }
                continue;
            }

            $allDigits = preg_replace('/\D+/', '', $seg) ?? '';
            $hasExplicitPhonePrefix = (bool) preg_match('/^(?:tel\s*\/\s*fax|telp(?:on)?|telepon|tel|hp|whatsapp|wa)\b/iu', $seg);

            if (strlen($allDigits) >= 8 || ($hasExplicitPhonePrefix && strlen($allDigits) >= 6)) {
                $isWa = (bool) preg_match('/\b(?:wa|whatsapp)\b/i', $seg);
                $cleanPhone = preg_replace('/^(?:tel\s*\/\s*fax|telp(?:on)?|telepon|tel|hp|whatsapp|wa)\s*:?\s*/iu', '', $seg) ?? $seg;
                $cleanPhone = trim($cleanPhone);
                if ($cleanPhone === '') {
                    continue;
                }

                $href = null;
                if (! str_contains($cleanPhone, ',') && ! preg_match('/\bext\.?\b/i', $cleanPhone)) {
                    $digits = preg_replace('/\D+/', '', $cleanPhone) ?? '';
                    if (strlen($digits) >= 7) {
                        if ($isWa) {
                            $waDigits = str_starts_with($digits, '0') ? ('62' . substr($digits, 1)) : $digits;
                            $href = 'https://wa.me/' . $waDigits;
                        } elseif (! str_contains($cleanPhone, '-70')) {
                            $href = 'tel:' . $digits;
                        }
                    }
                }

                $channels[] = [
                    'type' => $isWa ? 'whatsapp' : 'phone',
                    'icon' => $isWa ? 'fa-whatsapp' : 'fa-phone',
                    'badge_class' => 'is-phone',
                    'value' => $cleanPhone,
                    'href' => $href,
                ];
            }
        }

        return $channels;
    }

    private function normalizeObfuscatedContactText(string $text): string
    {
        return str_ireplace(['[at]', '[dot]'], ['@', '.'], $text);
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
