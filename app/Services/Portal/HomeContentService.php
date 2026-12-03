<?php

namespace App\Services\Portal;

use App\Models\Menu;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class HomeContentService
{
    private const TONE_PALETTE = [
        'sc-tone-jdih',
        'sc-tone-ppid',
        'sc-tone-satudata',
        'sc-tone-jupeten',
        'sc-tone-sembara',
        'sc-tone-elib',
    ];

    private const GPR_BADGE_ICONS = [
        'fa-shield',
        'fa-globe',
        'fa-check-circle',
        'fa-bullhorn',
        'fa-newspaper-o',
    ];
    public function getServiceCards(string $locale): array
    {
        return [
            [
                'icon' => 'fa-bolt',
                'image' => asset('assets/img/FRZR-logo.png'),
                'badge' => __('portal.home.service_cards.frzr.badge', [], $locale),
                'title' => __('portal.home.service_cards.frzr.title', [], $locale),
                'desc' => __('portal.home.service_cards.frzr.desc', [], $locale),
                'cta' => __('portal.home.service_cards.frzr.cta', [], $locale),
                'url' => route('public.layanan', ['tab' => 'perizinan', 'sub' => 'frzr']),
                'external' => false,
                'emergency' => false,
            ],
            [
                'icon' => 'fa-building-o',
                'image' => asset('assets/img/IBN-logo.png'),
                'badge' => __('portal.home.service_cards.ibn.badge', [], $locale),
                'title' => __('portal.home.service_cards.ibn.title', [], $locale),
                'desc' => __('portal.home.service_cards.ibn.desc', [], $locale),
                'cta' => __('portal.home.service_cards.ibn.cta', [], $locale),
                'url' => route('public.layanan', ['tab' => 'perizinan', 'sub' => 'ibn']),
                'external' => false,
                'emergency' => false,
            ],
            [
                'icon' => 'fa-commenting-o',
                'image' => asset('assets/img/SP4N-logo.png'),
                'badge' => __('portal.home.service_cards.lapor.badge', [], $locale),
                'title' => __('portal.home.service_cards.lapor.title', [], $locale),
                'desc' => __('portal.home.service_cards.lapor.desc', [], $locale),
                'cta' => __('portal.home.service_cards.lapor.cta', [], $locale),
                'url' => 'https://www.lapor.go.id',
                'external' => true,
                'emergency' => false,
            ],
            [
                'icon' => 'fa-exclamation-triangle',
                'image' => asset('assets/img/emergency-logo.png'),
                'badge' => __('portal.home.service_cards.emergency.badge', [], $locale),
                'title' => __('portal.home.service_cards.emergency.title', [], $locale),
                'desc' => __('portal.home.service_cards.emergency.desc', [], $locale),
                'cta' => __('portal.home.service_cards.emergency.cta', [], $locale),
                'url' => '#',
                'external' => false,
                'emergency' => true,
            ],
        ];
    }

    public function getStrategicInformation(string $locale, Collection $siaranPersList, Collection $beritaTerbaru): array
    {
        $featuredPost = $siaranPersList->first();

        return [
            'featured' => $this->buildFeaturedRelease($locale, $featuredPost),
            'news_cards' => $this->buildCompactNewsCards($locale, $beritaTerbaru),
        ];
    }

    public function getShortcuts(string $locale = 'id'): array
    {
        $isEn = $locale === 'en';

        // 1. Tautan Pintas: ditarik dari tabel `menu` dengan parent = 79 (Tautan BAPETEN)
        $quickMenus = Menu::query()
            ->where('parent', 79)
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $quickLinks = [];
        foreach ($quickMenus as $idx => $m) {
            $quickLinks[] = $this->mapMenuToShortcutCard($m, $idx, $isEn);
        }

        // 2. Tautan Internasional: ditarik dari tabel `menu` dengan parent = 86 (Tautan Internasional)
        $intlMenus = Menu::query()
            ->where('parent', 86)
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $intlLinks = [];
        foreach ($intlMenus as $idx => $m) {
            $intlLinks[] = $this->mapMenuToShortcutCard($m, $idx, $isEn);
        }

        return [
            'quick_links' => $quickLinks,
            'international_links' => $intlLinks,
            'gpr' => $this->getGprData($locale),
        ];
    }

    /**
     * 3. Artikel GPR: membaca langsung kolom `route` dan `content` dari tabel `menu` (type = 3 / Tab RSS).
     * - Jika `route` berisi link widget JS (seperti widget GPR Kominfo), memuat widget dari link DB tersebut.
     * - Jika `route` berisi link RSS Feed XML, menarik dan mem-parsing daftar artikel dari link RSS tersebut.
     */
    public function getGprData(string $locale = 'id'): array
    {
        $isEn = $locale === 'en';

        $headerMenu = Menu::query()
            ->where('type', '3')
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->first();

        if (! $headerMenu) {
            return [
                'id' => null,
                'mode' => 'empty',
                'header_title' => '',
                'status_tag' => __('portal.home.shortcuts.gpr_latest', [], $locale),
                'widget_html' => '',
                'script_url' => '',
                'items' => [],
            ];
        }

        $headerTitle = $headerMenu->localizedName($locale);
        $routeUrl = trim((string) $headerMenu->route);
        $contentHtml = trim($headerMenu->localizedContent($locale));

        // Apabila link pada kolom `route` adalah script widget JS (atau konten berisi container widget GPR)
        if (str_ends_with(strtolower($routeUrl), '.js') || str_contains($contentHtml, 'gpr-kominfo-widget-container')) {
            $hasInlineScript = stripos($contentHtml, '<script') !== false;

            return [
                'id' => $headerMenu->id,
                'mode' => 'widget',
                'header_title' => $headerTitle,
                'status_tag' => __('portal.home.shortcuts.gpr_latest', [], $locale),
                'widget_html' => $contentHtml !== '' ? $contentHtml : '<div id="gpr-kominfo-widget-container"></div>',
                'script_url' => (! $hasInlineScript && $routeUrl !== '' && $routeUrl !== '#') ? $routeUrl : '',
                'items' => [],
            ];
        }

        // Apabila admin memasukkan link RSS Feed (XML) pada kolom `route` di menu RSS (type=3)
        $items = [];
        if ($routeUrl !== '' && $routeUrl !== '#' && (str_starts_with($routeUrl, 'http://') || str_starts_with($routeUrl, 'https://'))) {
            $items = $this->fetchRssFeedItems($routeUrl, $headerTitle);
        }

        return [
            'id' => $headerMenu->id,
            'mode' => 'rss',
            'header_title' => $headerTitle,
            'status_tag' => __('portal.home.shortcuts.gpr_latest', [], $locale),
            'widget_html' => $contentHtml,
            'script_url' => '',
            'items' => $items,
        ];
    }

    private function fetchRssFeedItems(string $feedUrl, string $defaultSource): array
    {
        $cacheKey = 'portal.gpr_rss.' . md5($feedUrl . '|' . $defaultSource);

        return Cache::remember($cacheKey, 600, function () use ($feedUrl, $defaultSource): array {
            try {
                $ctx = stream_context_create([
                    'http' => [
                        'timeout' => 4,
                        'user_agent' => 'BAPETEN-Portal-RSS/1.0',
                    ],
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                    ],
                ]);
                $xmlRaw = @file_get_contents($feedUrl, false, $ctx);
                if (! is_string($xmlRaw) || trim($xmlRaw) === '') {
                    return [];
                }

                $xml = @simplexml_load_string($xmlRaw, 'SimpleXMLElement', LIBXML_NOCDATA);
                if (! $xml) {
                    return [];
                }

                $entries = [];
                if (isset($xml->channel->item)) {
                    foreach ($xml->channel->item as $item) {
                        $entries[] = [
                            'title' => trim((string) $item->title),
                            'link' => trim((string) $item->link),
                            'date' => trim((string) $item->pubDate),
                        ];
                    }
                } elseif (isset($xml->entry)) {
                    foreach ($xml->entry as $entry) {
                        $link = '';
                        if (isset($entry->link['href'])) {
                            $link = trim((string) $entry->link['href']);
                        } elseif (isset($entry->link)) {
                            $link = trim((string) $entry->link);
                        }
                        $entries[] = [
                            'title' => trim((string) $entry->title),
                            'link' => $link,
                            'date' => trim((string) ($entry->updated ?? $entry->published ?? '')),
                        ];
                    }
                }

                $items = [];
                foreach (array_slice($entries, 0, 5) as $entry) {
                    if ($entry['title'] === '') {
                        continue;
                    }
                    $dateLabel = $entry['date'] !== '' ? date('d M Y', strtotime($entry['date']) ?: time()) : '';
                    $items[] = [
                        'title' => $entry['title'],
                        'url' => $entry['link'] !== '' ? $entry['link'] : '#',
                        'external' => true,
                        'meta' => $dateLabel !== '' ? ($defaultSource . ' • ' . $dateLabel) : $defaultSource,
                    ];
                }

                return $items;
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    private function mapMenuToShortcutCard(Menu $m, int $index, bool $isEn): array
    {
        $rawName = trim(strip_tags((string) ($isEn && ! empty($m->english_name) ? $m->english_name : $m->name)));
        $cleanName = preg_replace('/_(?:kanan|kiri|atas|bawah)$/i', '', $rawName) ?? $rawName;
        $url = $this->normalizeMenuRouteUrl((string) $m->route);
        $external = $this->isExternalRouteUrl((string) $m->route);

        $imageUrl = null;
        if (! empty($m->data)) {
            $fileName = basename((string) $m->data);
            if (is_file(public_path('uploads/menu/' . $fileName))) {
                $imageUrl = url('uploads/menu/' . $fileName);
            }
        }

        $visual = $this->resolveShortcutVisual($cleanName, $index);

        return [
            'id' => $m->id,
            'name' => $cleanName,
            'url' => $url,
            'external' => $external,
            'image' => $imageUrl,
            'tone' => $visual['tone'],
            'text' => $visual['text'],
            'icon' => $visual['icon'],
        ];
    }

    private function resolveShortcutVisual(string $name, int $index): array
    {
        $upper = strtoupper(trim($name));

        $presets = [
            'JDIH' => ['tone' => 'sc-tone-jdih', 'text' => 'JDIH', 'icon' => null],
            'PPID' => ['tone' => 'sc-tone-ppid', 'text' => 'PPID', 'icon' => null],
            'KIP' => ['tone' => 'sc-tone-ppid', 'text' => 'KIP', 'icon' => null],
            'SATUDATA' => ['tone' => 'sc-tone-satudata', 'text' => null, 'icon' => 'fa-database'],
            'JUPETEN' => ['tone' => 'sc-tone-jupeten', 'text' => null, 'icon' => 'fa-book'],
            'SEMBARA' => ['tone' => 'sc-tone-sembara', 'text' => null, 'icon' => 'fa-certificate'],
            'E-LIB' => ['tone' => 'sc-tone-elib', 'text' => null, 'icon' => 'fa-university'],
            'SIPPATEN' => ['tone' => 'sc-tone-sembara', 'text' => null, 'icon' => 'fa-check-square-o'],
            'REKRUTMEN' => ['tone' => 'sc-tone-satudata', 'text' => null, 'icon' => 'fa-user-plus'],
            'MASJID ALHIDAYAH' => ['tone' => 'sc-tone-jupeten', 'text' => null, 'icon' => 'fa-building'],
            'REFORMASI BIROKRASI' => ['tone' => 'sc-tone-elib', 'text' => 'RB', 'icon' => null],
            'IAEA' => ['tone' => 'sc-tone-ppid', 'text' => null, 'icon' => 'fa-globe'],
            'FNCA' => ['tone' => 'sc-tone-jupeten', 'text' => 'FNCA', 'icon' => null],
            'APSN' => ['tone' => 'sc-tone-sembara', 'text' => 'APSN', 'icon' => null],
            'ANSN' => ['tone' => 'sc-tone-elib', 'text' => 'ANSN', 'icon' => null],
        ];

        if (isset($presets[$upper])) {
            return $presets[$upper];
        }

        $tone = self::TONE_PALETTE[$index % count(self::TONE_PALETTE)];
        if (mb_strlen($upper) <= 4) {
            return ['tone' => $tone, 'text' => $upper, 'icon' => null];
        }

        return ['tone' => $tone, 'text' => null, 'icon' => 'fa-external-link'];
    }

    private function normalizeMenuRouteUrl(string $route): string
    {
        $trimmed = trim($route);
        if ($trimmed === '' || $trimmed === '#') {
            return '#';
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        if (preg_match('/^[a-z0-9.-]+\.[a-z]{2,}(?:\/.*)?$/i', $trimmed)) {
            return 'https://' . $trimmed;
        }

        return '/' . ltrim($trimmed, '/');
    }

    private function isExternalRouteUrl(string $route): bool
    {
        $url = $this->normalizeMenuRouteUrl($route);

        return str_starts_with($url, 'http://') || str_starts_with($url, 'https://');
    }

    private function buildFeaturedRelease(string $locale, ?Post $featuredPost): ?array
    {
        if (! $featuredPost) {
            return null;
        }

        return [
            'badge_category' => $featuredPost->kategori?->display_name ?: __('portal.home.strategic.press_release', [], $locale),
            'badge_number' => 'ID #' . $featuredPost->id,
            'date' => $featuredPost->formatted_date,
            'unit' => $featuredPost->sumber ?: __('portal.home.strategic.default_unit', [], $locale),
            'views' => $featuredPost->formatted_views . ' ' . __('portal.home.strategic.views_suffix', [], $locale),
            'title' => $featuredPost->localizedJudul($locale),
            'description' => $featuredPost->excerpt,
            'image' => $featuredPost->image_news_url,
            'url' => $featuredPost->detail_url,
        ];
    }

    private function buildCompactNewsCards(string $locale, Collection $beritaTerbaru): array
    {
        return $beritaTerbaru
            ->take(3)
            ->map(function (Post $dbPost) use ($locale): array {
                return [
                    'id' => (int) $dbPost->id,
                    'title' => Str::limit($dbPost->localizedJudul($locale), 85),
                    'excerpt' => Str::limit($dbPost->excerpt, 130),
                    'url' => $dbPost->detail_url,
                    'thumb' => $dbPost->thumbnail_url,
                ];
            })
            ->values()
            ->all();
    }
}

