<?php

namespace App\Services\Portal;

use App\Models\Menu;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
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
        $isEn = $locale === 'en';

        return [
            [
                'icon' => 'fa-bolt',
                'image' => asset('assets/img/FRZR-logo.png'),
                'badge' => 'FRZR',
                'title' => $isEn ? 'Radiation Facilities & Radioactive Material Licensing' : 'Perizinan Fasilitas Radiasi dan Zat Radioaktif',
                'desc' => $isEn ? 'Licensing services for radiation facilities and radioactive material utilization' : 'Layanan izin pemanfaatan fasilitas radiasi dan zat radioaktif',
                'cta' => $isEn ? 'Open FRZR Licensing' : 'Buka Perizinan FRZR',
                'url' => route('public.layanan', ['tab' => 'perizinan', 'sub' => 'frzr']),
                'external' => false,
                'emergency' => false,
            ],
            [
                'icon' => 'fa-building-o',
                'image' => asset('assets/img/IBN-logo.png'),
                'badge' => 'IBN',
                'title' => $isEn ? 'Nuclear Installations and Materials Licensing' : 'Perizinan Instalasi dan Bahan Nuklir',
                'desc' => $isEn ? 'Licensing services for Nuclear Installations and Materials' : 'Layanan izin Instalasi dan Bahan Nuklir',
                'cta' => $isEn ? 'Open IBN Licensing' : 'Buka Perizinan IBN',
                'url' => route('public.layanan', ['tab' => 'perizinan', 'sub' => 'ibn']),
                'external' => false,
                'emergency' => false,
            ],
            [
                'icon' => 'fa-commenting-o',
                'image' => asset('assets/img/SP4N-logo.png'),
                'badge' => 'SP4N LAPOR',
                'title' => $isEn ? 'Public Complaints' : 'Pengaduan Masyarakat',
                'desc' => $isEn ? 'Official aspiration and complaint channel SP4N LAPOR and Whistleblower' : 'Saluran aspirasi dan pengaduan resmi SP4N LAPOR dan Whistleblower',
                'cta' => $isEn ? 'Submit Complaint' : 'Kirim Pengaduan',
                'url' => 'https://www.lapor.go.id',
                'external' => true,
                'emergency' => false,
            ],
            [
                'icon' => 'fa-exclamation-triangle',
                'image' => asset('assets/img/emergency-logo.png'),
                'badge' => $isEn ? '24 HOURS' : '24 JAM',
                'title' => $isEn ? 'Nuclear Emergency' : 'Kedaruratan Nuklir',
                'desc' => $isEn ? '24-hour rapid response hotline for radiation incident handling' : 'Hotline respons cepat 24 jam penanganan insiden radiasi',
                'cta' => $isEn ? 'Contact Emergency Hotline' : 'Hubungi Hotline Darurat',
                'url' => '#',
                'external' => false,
                'emergency' => true,
            ],
        ];
    }

    public function getStrategicInformation(string $locale, Collection $siaranPersList, Collection $beritaTerbaru): array
    {
        $isEn = $locale === 'en';
        $featuredPost = $siaranPersList->first() ?? $beritaTerbaru->first();

        return [
            'featured' => $this->buildFeaturedRelease($isEn, $featuredPost),
            'news_cards' => $this->buildCompactNewsCards($isEn, $beritaTerbaru),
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
     * 3. Artikel GPR: ditarik langsung dari tabel `menu` (type = 3 / RSS, #163 GPR Kominfo)
     * yang menyimpan container `<div id="gpr-kominfo-widget-container"></div>` untuk widget resmi Kominfo.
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

        $headerTitle = $headerMenu
            ? trim(strip_tags((string) ($isEn && ! empty($headerMenu->english_name) ? $headerMenu->english_name : $headerMenu->name)))
            : 'GPR Kominfo';

        $widgetHtml = ($headerMenu && trim((string) $headerMenu->content) !== '')
            ? (string) $headerMenu->content
            : '<div id="gpr-kominfo-widget-container"></div>';

        return [
            'id' => $headerMenu?->id,
            'header_title' => $headerTitle,
            'widget_html' => $widgetHtml,
            'script_url' => 'https://widget.kominfo.go.id/gpr-widget-kominfo.min.js',
        ];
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

    private function buildFeaturedRelease(bool $isEn, ?object $featuredPost): array
    {
        if (! $featuredPost) {
            return [
                'badge_category' => $isEn ? 'Press Release' : 'Siaran Pers',
                'badge_number' => '-',
                'date' => '-',
                'unit' => $isEn ? 'Bureau of Legal Affairs, Cooperation, and Public Communication' : 'Biro Hukum, Kerja Sama, dan Komunikasi Publik',
                'views' => $isEn ? '0 views' : '0 dilihat',
                'title' => $isEn ? 'No press release available' : 'Belum ada siaran pers tersedia',
                'description' => $isEn ? 'Press release content will appear here once published.' : 'Konten siaran pers akan tampil di sini setelah dipublikasikan.',
                'image' => asset('assets/img/default-news.svg'),
                'url' => route('public.publikasi', ['kategori' => 'siaran-pers']),
            ];
        }

        return [
            'badge_category' => $featuredPost->kategori?->nama_kategori ?: ($isEn ? 'Press Release' : 'Siaran Pers'),
            'badge_number' => 'ID #' . $featuredPost->id,
            'date' => $featuredPost->formatted_date,
            'unit' => $featuredPost->sumber ?: ($isEn ? 'Bureau of Legal Affairs, Cooperation, and Public Communication' : 'Biro Hukum, Kerja Sama, dan Komunikasi Publik'),
            'views' => $featuredPost->formatted_views . ($isEn ? ' views' : ' dilihat'),
            'title' => (string) $featuredPost->judul,
            'description' => $featuredPost->excerpt ?: ($isEn ? 'Read the full release on the detail page.' : 'Baca siaran pers selengkapnya pada halaman detail.'),
            'image' => $featuredPost->image_news_url,
            'url' => $featuredPost->detail_url,
        ];
    }

    private function buildCompactNewsCards(bool $isEn, Collection $beritaTerbaru): array
    {
        return $beritaTerbaru
            ->take(3)
            ->map(function (object $dbPost) use ($isEn): array {
                $rawText = trim(strip_tags((string) ($dbPost->konten ?: $dbPost->abstrak ?: '')));
                $minutes = max(1, (int) ceil(str_word_count($rawText) / 200));

                return [
                    'title' => Str::limit((string) $dbPost->judul, 85),
                    'excerpt' => Str::limit($dbPost->excerpt, 130) ?: ($isEn ? 'Read the full article on the detail page.' : 'Baca berita selengkapnya pada halaman detail.'),
                    'read_time' => $minutes . ($isEn ? ' min read' : ' menit baca'),
                    'url' => $dbPost->detail_url,
                    'thumb' => $dbPost->thumbnail_url,
                ];
            })
            ->values()
            ->all();
    }
}

