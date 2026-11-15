<?php

namespace App\Services\Portal;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class HomeContentService
{
    public function getServiceCards(string $locale): array
    {
        $isEn = $locale === 'en';

        return [
            [
                'icon' => 'fa-bolt',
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

    public function getShortcuts(): array
    {
        return [
            'quick_links' => [
                ['name' => 'JDIH', 'url' => 'https://jdih.bapeten.go.id', 'external' => true, 'tone' => 'sc-tone-jdih', 'text' => 'JDIH', 'icon' => null],
                ['name' => 'PPID', 'url' => 'https://ppid.bapeten.go.id', 'external' => true, 'tone' => 'sc-tone-ppid', 'text' => 'PPID', 'icon' => null],
                ['name' => 'Satudata', 'url' => 'https://satudata.bapeten.go.id', 'external' => true, 'tone' => 'sc-tone-satudata', 'text' => null, 'icon' => 'fa-database'],
                ['name' => 'JUPETEN', 'url' => 'https://jurnal.bapeten.go.id', 'external' => true, 'tone' => 'sc-tone-jupeten', 'text' => null, 'icon' => 'fa-book'],
                ['name' => 'SEMBARA', 'url' => route('public.layanan'), 'external' => false, 'tone' => 'sc-tone-sembara', 'text' => null, 'icon' => 'fa-certificate'],
                ['name' => 'e-LIB', 'url' => 'https://perpustakaan.bapeten.go.id', 'external' => true, 'tone' => 'sc-tone-elib', 'text' => null, 'icon' => 'fa-university'],
            ],
            'international_links' => [
                ['name' => 'IAEA', 'url' => 'https://www.iaea.org', 'external' => true, 'tone' => 'sc-tone-ppid', 'text' => null, 'icon' => 'fa-globe'],
                ['name' => 'FNCA', 'url' => 'https://www.fnca.mext.go.jp/english/', 'external' => true, 'tone' => 'sc-tone-jupeten', 'text' => 'FNCA', 'icon' => null],
            ],
        ];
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

