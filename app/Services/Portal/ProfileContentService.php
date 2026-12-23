<?php

namespace App\Services\Portal;

use App\Models\Menu;
use App\Models\Post;
use App\Services\Portal\Parsers\ProfileSectionParser;
use App\Support\PortalHtml;
use Illuminate\Support\Collection;

/**
 * Orchestrator data halaman Profil (/profil).
 * Memuat seluruh menu & post terkait dalam 2 batch query lalu memetakannya melalui ProfileSectionParser.
 */
class ProfileContentService
{
    private const MENU_ALIASES = [
        51 => ['sejarah'],
        52 => ['tusi', 'tugas dan fungsi', 'tugas pokok dan fungsi'],
        53 => ['visi & misi', 'visi dan misi', 'visi misi'],
        54 => ['struktur organisasi'],
        55 => ['lingkup kegiatan', 'ruang lingkup'],
        56 => ['arti simbol', 'arti logo'],
        57 => ['program prioritas'],
    ];

    public function __construct(
        private readonly MenuPostResolver $resolver,
        private readonly ProfileSectionParser $parser
    ) {}

    public function getProfilData(): array
    {
        $batch = $this->resolver->loadBatchTree(self::MENU_ALIASES, [55, 57]);
        $menus = $batch['menusByDefaultId'];
        $childrenByParent = $batch['childrenByParent'];
        $posts = $batch['postsByMenuId'];

        $buildBase = fn (int $id): array => $this->resolver->formatSection(
            $menus[$id] ?? null,
            isset($menus[$id]) && $menus[$id] ? ($posts[$menus[$id]->id] ?? null) : null,
            $id
        );

        $visiBase = $buildBase(53);
        $tusiBase = $buildBase(52);

        return [
            'tabs' => $this->tabs(),
            'sub_tabs' => [
                'sejarah' => __('portal.profil.sub_tabs.sejarah'),
                'visi-misi' => __('portal.profil.sub_tabs.visi_misi'),
                'tugas-fungsi' => __('portal.profil.sub_tabs.tugas_fungsi'),
            ],
            'sejarah' => $this->buildSejarah($buildBase(51)),
            'visi_misi' => array_merge($visiBase, $this->parser->parseVisiMisi($visiBase['content_html'])),
            'tugas_fungsi' => array_merge($tusiBase, $this->parser->parseTugasFungsi($tusiBase['content_html'])),
            'struktur' => $buildBase(54),
            'ruang_lingkup' => $this->buildRuangLingkup($buildBase(55), $childrenByParent, $posts),
            'arti_logo' => $this->buildArtiLogo($buildBase(56)),
            'program_prioritas' => $this->buildProgramPrioritas(
                $buildBase(57),
                $menus[57] ?? null,
                $childrenByParent,
                $posts
            ),
        ];
    }

    /**
     * Kompatibilitas publik untuk resolusi 1 menu tunggal.
     *
     * @param  list<string>  $menuNameAliases
     */
    public function resolveFromMenuRoute(int $defaultMenuId, array $menuNameAliases = []): array
    {
        return $this->resolver->resolveSingle($defaultMenuId, $menuNameAliases);
    }

    /**
     * Kompatibilitas publik untuk normalisasi & sanitasi HTML konten.
     */
    public function normalizeContentHtml(string $html): string
    {
        return PortalHtml::normalizeContentHtml($html);
    }

    private function tabs(): array
    {
        return [
            'tentang' => ['label' => __('portal.profil.tabs.tentang')],
            'struktur' => ['label' => __('portal.profil.tabs.struktur')],
            'ruang-lingkup' => ['label' => __('portal.profil.tabs.ruang_lingkup')],
            'arti-logo' => ['label' => __('portal.profil.tabs.arti_logo')],
            'program-prioritas' => ['label' => __('portal.profil.tabs.program_prioritas')],
        ];
    }

    private function buildSejarah(array $section): array
    {
        $parsed = $this->parser->parseSejarah($section['content_html']);

        return array_merge($section, [
            'title' => $parsed['custom_title'] !== '' ? $parsed['custom_title'] : $section['title'],
            'intro' => $parsed['intro'],
            'periods' => $parsed['periods'],
        ]);
    }

    /**
     * @param  Collection<int, Collection<int, Menu>>  $childrenByParent
     * @param  array<int, Post>  $postsByMenuId
     */
    private function buildRuangLingkup(array $main, Collection $childrenByParent, array $postsByMenuId): array
    {
        $sections = $this->parser->parseRuangLingkup($main['content_html']);
        $parentId = (int) ($main['menu_id'] ?: 55);

        foreach ($childrenByParent->get($parentId, collect()) as $child) {
            $post = $postsByMenuId[$child->id] ?? null;
            $childHtml = $post?->localizedKonten() ?: ($child->localizedContent() ?: '');
            if (trim(strip_tags((string) $childHtml)) === '') {
                continue;
            }

            $localizedTitle = $post?->localizedJudul() ?? '';
            $sections[] = [
                'heading' => $localizedTitle !== '' ? $localizedTitle : $child->localizedName(),
                'intro' => PortalHtml::plainText((string) $childHtml),
                'items' => [],
            ];
        }

        $main['sections'] = $sections;

        return $main;
    }

    private function buildArtiLogo(array $section): array
    {
        $parsed = $this->parser->parseArtiLogo($section['content_html']);
        $section['items'] = $parsed['items'];
        if ($parsed['caption'] !== '') {
            $section['caption'] = $parsed['caption'];
        }
        $section['image_url'] = $section['thumbnail_url']
            ?: ($section['image_news_url'] ?: ($parsed['content_image_url'] ?: null));

        return $section;
    }

    /**
     * Memetakan Program Prioritas dengan arsitektur: 1 Berita (Post) = 1 Poin (I., II., III., ...).
     * Sumber poin dikumpulkan dari:
     * 1. Sub-menu aktif di bawah Menu Program Prioritas (#57), terurut menurut `menu.order`.
     * 2. Berita aktif (`status_id = 1`) yang dikaitkan langsung ke `menu_id = 57` pada form Kelola Berita.
     *
     * @param  Collection<int, Collection<int, Menu>>  $childrenByParent
     * @param  array<int, Post>  $postsByMenuId
     */
    private function buildProgramPrioritas(
        array $main,
        ?Menu $mainMenu,
        Collection $childrenByParent,
        array $postsByMenuId
    ): array {
        $parentId = (int) ($mainMenu?->id ?? ($main['menu_id'] ?: 57));
        $isEn = app()->getLocale() === 'en';

        // Hanya anggap Menu #57 punya post pengantar tersendiri jika `menu.route` eksplisit menunjuk slug/ID post
        $explicitMainRoute = $this->resolver->extractSlugOrId($mainMenu?->route);
        if ($explicitMainRoute === null) {
            $rawMenuContent = $mainMenu ? $mainMenu->localizedContent() : '';
            $normalizedMenuContent = PortalHtml::normalizeContentHtml((string) $rawMenuContent);
            $isMenuEnBlank = $isEn && trim(strip_tags($normalizedMenuContent)) === '';

            $main['id'] = null;
            $main['slug'] = '';
            $main['content_html'] = $normalizedMenuContent;
            $main['title'] = $isMenuEnBlank
                ? ''
                : ($mainMenu ? ($isEn ? trim(strip_tags((string) $mainMenu->english_name)) : $mainMenu->localizedName()) : '');
        }

        $seenPostIds = [];
        if (! empty($main['id'])) {
            $seenPostIds[(int) $main['id']] = true;
        }

        $points = [];

        // 1. Poin dari sub-menu aktif di bawah Menu #57
        foreach ($childrenByParent->get($parentId, collect()) as $child) {
            $post = $postsByMenuId[$child->id] ?? null;
            if ($post && isset($seenPostIds[(int) $post->id])) {
                continue;
            }

            $html = $post?->localizedKonten() ?: ($child->localizedContent() ?: '');
            if (trim(strip_tags((string) $html)) === '') {
                continue;
            }

            if ($post) {
                $seenPostIds[(int) $post->id] = true;
            }

            $normalized = PortalHtml::normalizeContentHtml((string) $html);
            $abstrak = (string) ($post?->localizedAbstrak() ?? '');
            $localizedJudul = trim((string) ($post?->localizedJudul() ?? ''));
            $rawTitle = $localizedJudul !== ''
                ? $localizedJudul
                : ($isEn ? trim(strip_tags((string) $child->english_name)) : $child->localizedName());

            $position = count($points) + 1;
            $parsedPoint = $this->parser->parseProgramPrioritasPoint($normalized, $rawTitle, $abstrak);

            $points[] = [
                'id' => $post?->id,
                'menu_id' => (int) $child->id,
                'anchor_id' => 'menu-' . $child->id,
                'raw_title' => $rawTitle,
                'label' => $this->parser->formatRomanPointLabel($rawTitle, $position),
                'intro' => $parsedPoint['intro'],
                'cards' => $parsedPoint['cards'],
                'source' => $parsedPoint['source'],
                'content_html' => $normalized,
            ];
        }

        // 2. Poin dari berita aktif yang dikaitkan langsung ke Menu Terkait = Program Prioritas (menu_id = 57)
        $directPostsQuery = Post::query()
            ->where('menu_id', $parentId)
            ->where('status_id', 1)
            ->orderBy('tgl_tayang')
            ->orderBy('id');

        if ($isEn) {
            $directPostsQuery->where(function ($q) {
                $q->where('bahasa', '2')
                    ->orWhere(function ($en) {
                        $en->whereNotNull('judul_en')->where('judul_en', '!=', '');
                    });
            });
        } else {
            $directPostsQuery->where('bahasa', '1');
        }

        foreach ($directPostsQuery->get() as $directPost) {
            if (isset($seenPostIds[(int) $directPost->id])) {
                continue;
            }

            $html = (string) $directPost->localizedKonten();
            $rawTitle = trim((string) $directPost->localizedJudul());
            if ($rawTitle === '' && trim(strip_tags($html)) === '') {
                continue;
            }

            $seenPostIds[(int) $directPost->id] = true;
            $normalized = PortalHtml::normalizeContentHtml($html);
            $abstrak = (string) ($directPost->localizedAbstrak() ?? '');
            $position = count($points) + 1;
            $parsedPoint = $this->parser->parseProgramPrioritasPoint($normalized, $rawTitle, $abstrak);

            $points[] = [
                'id' => (int) $directPost->id,
                'menu_id' => $parentId,
                'anchor_id' => 'post-' . $directPost->id,
                'raw_title' => $rawTitle,
                'label' => $this->parser->formatRomanPointLabel($rawTitle, $position),
                'intro' => $parsedPoint['intro'],
                'cards' => $parsedPoint['cards'],
                'source' => $parsedPoint['source'],
                'content_html' => $normalized,
            ];
        }

        // Judul utama & paragraf subtitle halaman (di atas garis emas)
        $main['structured'] = empty($points)
            ? $this->parser->parseProgramPrioritas((string) ($main['content_html'] ?? ''))
            : ['parsed' => false, 'intro' => [], 'sections' => [], 'source' => ''];

        $main['intro_paragraphs'] = [];
        if (! empty($main['content_html']) && empty($main['structured']['parsed'])) {
            foreach (PortalHtml::extractParagraphs((string) $main['content_html']) as $pText) {
                $main['intro_paragraphs'][] = e($pText);
            }
        }

        if ($main['title'] === '' && ! empty($points) && $mainMenu) {
            $main['title'] = $isEn
                ? (trim(strip_tags((string) $mainMenu->english_name)) ?: __('portal.profil.tabs.program_prioritas'))
                : $mainMenu->localizedName();
        }

        return [
            'main' => $main,
            'points' => $points,
            'items' => $points,
        ];
    }
}
