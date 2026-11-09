<?php

namespace App\Services\Portal;

use Illuminate\Database\Eloquent\Collection;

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
        return [
            'badge_category' => $isEn ? 'Press Release' : 'Siaran Pers',
            'badge_number' => 'No.002/SP/HM 00 04/BHKK/VIII/2026',
            'date' => $isEn ? '17 August 2026' : '17 Agustus 2026',
            'unit' => $isEn ? 'Bureau of Legal Affairs, Cooperation, and Public Communication' : 'Biro Hukum, Kerja Sama, dan Komunikasi Publik',
            'views' => $isEn ? '250 views' : '250 dilihat',
            'title' => $isEn
                ? 'Status of Ionizing Radiation Sources Following Earthquake in East Nusa Tenggara'
                : 'Status Sumber Radiasi Pengion Pasca Gempa di Nusa Tenggara Timur',
            'description' => $isEn
                ? 'In connection with the 7.7 Magnitude or Richter Scale (SR) earthquake that shook Flores Island in East Nusa Tenggara (NTT) on 15 August 2026, BAPETEN expresses its deepest sympathies and condolences for the loss of life in the incident. Following this disaster, BAPETEN also pays close attention to facilities utilizing ionizing radiation sources in both hospitals and industries in the affected areas.'
                : 'Sehubungan dengan kejadian gempa yang berkekuatan 7.7 Magnitudo atau Skala Richter (SR) yang telah mengguncang Pulau Flores di Nusa Tenggara Timur (NTT) pada 15 Agustus 2026, BAPETEN menyatakan turut prihatin dan berduka cita atas jatuhnya korban jiwa dalam peristiwa tersebut. Atas musibah ini, BAPETEN juga menaruh perhatian terhadap fasilitas yang memanfaatkan sumber radiasi pengion baik di rumah sakit maupun industri di daerah terdampak.',
            'image' => $featuredPost ? $featuredPost->image_news_url : asset('assets/img/default-news.svg'),
            'url' => $featuredPost ? $featuredPost->detail_url : route('public.publikasi', ['kategori' => 'siaran-pers']),
        ];
    }

    private function buildCompactNewsCards(bool $isEn, Collection $beritaTerbaru): array
    {
        $rawCards = [
            [
                'title' => $isEn
                    ? 'BAPETEN Holds 2026 Pancasila Sanctity Day Commemoration Ceremony'
                    : 'BAPETEN Selenggarakan Upacara Peringatan Hari Kesaktian Pancasila Tahun 2026',
                'excerpt' => $isEn
                    ? 'As a form of commitment to continuously uphold and practice the values of Pancasila, BAPETEN held a Commemoration Ceremony...'
                    : 'Sebagai bentuk komitmen untuk terus mempertahankan serta mengamalkan nilai-nilai Pancasila, BAPETEN menyelenggarakan Upacara...',
            ],
            [
                'title' => $isEn
                    ? 'BAPETEN Verifies Nuclear Medicine Facility in Solo and Radiotherapy in Bengkulu'
                    : 'BAPETEN Verifikasi Fasilitas Kedokteran Nuklir di Solo dan Radioterapi di Bengkulu',
                'excerpt' => $isEn
                    ? 'The Directorate of Licensing for Radiation Facilities and Radioactive Materials (DPFRZR) BAPETEN conducted parallel verification activities for Nuclear Medicine Facilities in...'
                    : 'Direktorat Perizinan Fasilitas Radiasi dan Zat Radioaktif (DPFRZR) BAPETEN melaksanakan kegiatan verifikasi secara paralel terhadap Fasilitas Kedokteran Nuklir di...',
            ],
            [
                'title' => $isEn
                    ? 'BAPETEN Holds 2026 Pancasila Sanctity Day Commemoration Ceremony'
                    : 'BAPETEN Selenggarakan Upacara Peringatan Hari Kesaktian Pancasila Tahun 2026',
                'excerpt' => $isEn
                    ? 'As a form of commitment to continuously uphold and practice the values of Pancasila, BAPETEN held a Commemoration Ceremony...'
                    : 'Sebagai bentuk komitmen untuk terus mempertahankan serta mengamalkan nilai-nilai Pancasila, BAPETEN menyelenggarakan Upacara...',
            ],
        ];

        $newsCards = [];
        foreach ($rawCards as $idx => $item) {
            $dbPost = $beritaTerbaru->get($idx);
            $newsCards[] = [
                'title' => $item['title'],
                'excerpt' => $item['excerpt'],
                'read_time' => $isEn ? '3 min read' : '3 menit baca',
                'url' => $dbPost ? $dbPost->detail_url : route('public.publikasi'),
                'thumb' => $dbPost ? $dbPost->thumbnail_url : asset('assets/img/default-news-thumb.svg'),
            ];
        }

        return $newsCards;
    }
}

