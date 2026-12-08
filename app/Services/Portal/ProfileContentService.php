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
     * @param  Collection<int, Collection<int, Menu>>  $childrenByParent
     * @param  array<int, Post>  $postsByMenuId
     */
    private function buildProgramPrioritas(
        array $main,
        ?Menu $mainMenu,
        Collection $childrenByParent,
        array $postsByMenuId
    ): array {
        $main['structured'] = $this->parser->parseProgramPrioritas((string) ($main['content_html'] ?? ''));
        $parentId = (int) ($main['menu_id'] ?: 57);
        $isEn = app()->getLocale() === 'en';

        $items = [];
        foreach ($childrenByParent->get($parentId, collect()) as $child) {
            $post = $postsByMenuId[$child->id] ?? null;
            $html = $post?->localizedKonten() ?: ($child->localizedContent() ?: '');
            if (trim(strip_tags((string) $html)) === '') {
                continue;
            }

            $normalized = PortalHtml::normalizeContentHtml((string) $html);
            $abstrak = PortalHtml::plainText((string) ($post?->localizedAbstrak() ?? ''));
            $localizedJudul = $post?->localizedJudul() ?? '';
            $childTitle = $localizedJudul !== ''
                ? $localizedJudul
                : ($isEn ? trim(strip_tags((string) $child->english_name)) : $child->localizedName());

            $items[] = [
                'id' => $post?->id,
                'menu_id' => $child->id,
                'menu_route' => $child->route,
                'short_label' => $isEn ? trim(strip_tags((string) $child->english_name)) : $child->localizedName(),
                'title' => $childTitle,
                'slug' => $post?->url ?? '',
                'detail_url' => $post ? route('public.berita.detail', $post->url ?: $post->id) : '',
                'content_html' => $normalized,
                'structured' => $this->parser->parseProgramPrioritas($normalized),
                'summary_paragraphs' => $this->parser->extractProgramPrioritasSummary($normalized, $abstrak),
            ];
        }

        if ($main['title'] === '' && ! empty($items) && $mainMenu) {
            $main['title'] = $isEn
                ? trim(strip_tags((string) $mainMenu->english_name))
                : $mainMenu->localizedName();
        }

        return [
            'main' => $main,
            'items' => $items,
        ];
    }
}
