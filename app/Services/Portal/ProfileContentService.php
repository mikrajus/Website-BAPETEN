<?php

namespace App\Services\Portal;

use App\Models\Menu;
use App\Models\Post;
use Illuminate\Support\Collection;

/**
 * Mengambil seluruh data konten halaman Profil (/profil) secara dinamis dari database
 * (tabel `post` dan `menu`), sehingga setiap perubahan/unggahan dari panel admin
 * langsung tampil tanpa teks hardcode di script.
 */
class ProfileContentService
{
    /**
     * Mengambil seluruh data konten untuk halaman Profil (/profil).
     */
    public function getProfilData(): array
    {
        return [
            'tabs' => $this->tabs(),
            'sub_tabs' => [
                'sejarah' => 'Sejarah',
                'visi-misi' => 'Visi & Misi',
                'tugas-fungsi' => 'Tugas dan Fungsi',
                'profil-bapeten' => 'Profil BAPETEN',
            ],
            'sejarah' => $this->findSectionByMenu(51, 'sejarah-bapeten-113626', 'Sejarah BAPETEN'),
            'visi_misi' => $this->findSectionByMenu(53, 'visi-dan-misi-113818', 'Visi dan Misi'),
            'tugas_fungsi' => $this->findSectionByMenu(52, 'tugas-pokok-dan-fungsi-bapeten-113723', 'Tugas Pokok dan Fungsi BAPETEN'),
            'profil_bapeten' => $this->findSectionByMenu(50, 'profil-bapeten-113414', 'Profil BAPETEN'),
            'struktur' => $this->findSectionByMenu(54, 'struktur-organisasi-bapeten-114017', 'Struktur Organisasi BAPETEN'),
            'ruang_lingkup' => $this->getRuangLingkupData(),
            'arti_logo' => $this->findSectionByMenu(56, 'arti-simbol-bapeten-114328', 'Arti Simbol BAPETEN'),
            'program_prioritas' => $this->getProgramPrioritasData(),
        ];
    }

    /**
     * Daftar 5 menu tab utama pada halaman Profil.
     */
    private function tabs(): array
    {
        return [
            'tentang' => ['label' => 'Tentang BAPETEN'],
            'struktur' => ['label' => 'Struktur Organisasi'],
            'ruang-lingkup' => ['label' => 'Ruang Lingkup'],
            'arti-logo' => ['label' => 'Arti Logo'],
            'program-prioritas' => ['label' => 'Program Prioritas'],
        ];
    }

    /**
     * Mencari artikel di tabel `post` berdasarkan relasi `menu_id` atau slug route pada tabel `menu`.
     */
    public function findSectionByMenu(int $menuId, string $defaultSlug, string $defaultTitle): array
    {
        $menu = Menu::find($menuId);
        $slugFromMenu = $this->extractSlugFromRoute($menu?->route);

        // 1. Cari post berdasarkan menu_id (prioritas utama jika diunggah lewat pilihan Menu di Admin)
        $post = Post::query()
            ->where('menu_id', $menuId)
            ->where('status_id', 1)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();

        // 2. Jika belum ketemu, cari berdasarkan slug dari kolom route di tabel menu
        if (! $post && $slugFromMenu !== '') {
            $post = Post::query()
                ->where('url', $slugFromMenu)
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->first();
        }

        // 3. Fallback ke defaultSlug di database
        if (! $post && $defaultSlug !== '') {
            $post = Post::query()
                ->where('url', $defaultSlug)
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->first();
        }

        // 4. Fallback pencarian judul
        if (! $post && $defaultTitle !== '') {
            $post = Post::query()
                ->whereRaw('LOWER(TRIM(judul)) = ?', [strtolower($defaultTitle)])
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->first();
        }

        $rawHtml = $post?->konten ?: ($menu?->content ?: '');

        return [
            'id' => $post?->id,
            'menu_id' => $menuId,
            'title' => $post?->judul ?: ($menu ? trim(strip_tags((string) $menu->name)) : $defaultTitle),
            'slug' => $post?->url ?: ($slugFromMenu ?: $defaultSlug),
            'content_html' => $this->normalizeContentHtml((string) $rawHtml),
            'updated_at' => $post?->updated_at,
        ];
    }

    /**
     * Mengambil data Ruang Lingkup dari `menu_id = 55` beserta sub-menu di bawahnya (`parent = 55`)
     * apabila sub-menu tersebut memiliki post atau konten di database.
     */
    private function getRuangLingkupData(): array
    {
        $main = $this->findSectionByMenu(55, 'ruang-lingkup-kegiatan-114129', 'Ruang Lingkup Kegiatan');

        $childMenus = Menu::query()
            ->where('parent', 55)
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $subSections = [];
        foreach ($childMenus as $child) {
            $childSlug = $this->extractSlugFromRoute($child->route);
            $post = Post::query()
                ->where(function ($q) use ($child, $childSlug) {
                    $q->where('menu_id', $child->id);
                    if ($childSlug !== '') {
                        $q->orWhere('url', $childSlug);
                    }
                })
                ->where('status_id', 1)
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->first();

            $html = $post?->konten ?: ($child->content ?: '');
            if (trim(strip_tags((string) $html)) !== '') {
                $subSections[] = [
                    'id' => $post?->id,
                    'menu_id' => $child->id,
                    'title' => $post?->judul ?: trim(strip_tags((string) $child->name)),
                    'content_html' => $this->normalizeContentHtml((string) $html),
                ];
            }
        }

        $main['sub_sections'] = $subSections;

        return $main;
    }

    /**
     * Mengambil data Program Prioritas dari `menu_id = 57` beserta seluruh sub-menu di bawahnya
     * (`parent = 57`, yaitu Program Prioritas 1, 2, 3, dst. di database).
     */
    private function getProgramPrioritasData(): array
    {
        $main = $this->findSectionByMenu(57, '', 'Program Prioritas');

        $childMenus = Menu::query()
            ->where('parent', 57)
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $items = [];
        foreach ($childMenus as $child) {
            $slug = $this->extractSlugFromRoute($child->route);
            $section = $this->findSectionByMenu(
                (int) $child->id,
                $slug,
                trim(strip_tags((string) $child->name))
            );

            if ($section['content_html'] !== '') {
                $section['short_label'] = trim(strip_tags((string) $child->name));
                $items[] = $section;
            }
        }

        // Jika belum ada child menu aktif tetapi ada post dengan judul "Program Prioritas"
        if (empty($items)) {
            $fallbackPosts = Post::query()
                ->where('judul', 'like', 'Program Prioritas%')
                ->where('status_id', 1)
                ->orderBy('id')
                ->get();

            foreach ($fallbackPosts as $idx => $fp) {
                $items[] = [
                    'id' => $fp->id,
                    'menu_id' => $fp->menu_id,
                    'short_label' => 'Program Prioritas ' . ($idx + 1),
                    'title' => $fp->judul,
                    'slug' => $fp->url,
                    'content_html' => $this->normalizeContentHtml((string) $fp->konten),
                ];
            }
        }

        return [
            'main' => $main,
            'items' => $items,
        ];
    }

    /**
     * Mengekstrak slug dari route berformat `/berita/{slug}` atau URL penuh `https://.../berita/{slug}`.
     */
    private function extractSlugFromRoute(?string $route): string
    {
        $trimmed = trim((string) $route);
        if ($trimmed === '' || $trimmed === '#') {
            return '';
        }

        if (preg_match('#/berita/(?:\d+/)?([^/?\#]+)#i', $trimmed, $matches)) {
            return trim($matches[1]);
        }

        return '';
    }

    /**
     * Menormalisasi URL gambar di dalam HTML dari database agar gambar lokal maupun legacy tampil dengan benar.
     */
    public function normalizeContentHtml(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        // 1. Ganti hardcoded localhost/127.0.0.1 pada /uploads/ menjadi path relatif /uploads/
        $normalized = preg_replace(
            '#https?://(?:127\.0\.0\.1|localhost)(?::\d+)?/uploads/#i',
            '/uploads/',
            $html
        ) ?? $html;

        // 2. Ganti path legacy /web/upload/... ke domain bapeten.go.id jika tidak ada di folder lokal public/web/upload
        $legacyBase = rtrim((string) config('legacy_media.base_url', 'https://www.bapeten.go.id'), '/');
        if ($legacyBase === '') {
            $legacyBase = 'https://www.bapeten.go.id';
        }

        $normalized = preg_replace_callback(
            '#(<img[^>]+src=["\'])(/web/upload/[^"\']+)(["\'])#i',
            function (array $m) use ($legacyBase): string {
                $localPath = public_path(ltrim($m[2], '/'));
                if (is_file($localPath)) {
                    return $m[1] . $m[2] . $m[3];
                }

                return $m[1] . $legacyBase . $m[2] . $m[3];
            },
            $normalized
        ) ?? $normalized;

        return $normalized;
    }
}
