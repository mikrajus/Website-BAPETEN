<?php

namespace App\Services\Portal;

use App\Models\Menu;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

/**
 * Mengambil seluruh data konten halaman Profil (/profil) secara dinamis
 * berdasarkan kolom `route` pada tabel `menu` yang mengarah ke tabel `post`,
 * kemudian memetakan isinya ke dalam struktur tampilan kartu/komponen asli.
 */
class ProfileContentService
{
    public function getProfilData(): array
    {
        return [
            'tabs' => $this->tabs(),
            'sub_tabs' => [
                'sejarah' => 'Sejarah',
                'visi-misi' => 'Visi Misi',
                'tugas-fungsi' => 'Tugas dan Fungsi',
            ],
            'sejarah' => $this->getSejarahData(),
            'visi_misi' => $this->getVisiMisiData(),
            'tugas_fungsi' => $this->getTugasFungsiData(),
            'struktur' => $this->resolveFromMenuRoute(54, ['struktur organisasi']),
            'ruang_lingkup' => $this->getRuangLingkupData(),
            'arti_logo' => $this->getArtiLogoData(),
            'program_prioritas' => $this->getProgramPrioritasData(),
        ];
    }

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
     * 1. Sejarah: membaca route dari Menu Sejarah (#51), lalu memetakan isi HTML post
     * ke dalam struktur timeline (.sejarah-periods, .sejarah-period-label, .sejarah-period-heading, .sejarah-period-text).
     */
    private function getSejarahData(): array
    {
        $section = $this->resolveFromMenuRoute(51, ['sejarah']);
        $html = $section['content_html'];

        $parsed = $this->parseSejarahTimeline($html);

        return array_merge($section, [
            'title' => $parsed['custom_title'] !== '' ? $parsed['custom_title'] : $section['title'],
            'intro' => $parsed['intro'],
            'periods' => $parsed['periods'],
        ]);
    }

    /**
     * Memetakan HTML editor ke komponen timeline Sejarah berdasarkan struktur Heading (H1, H2, H3, H4),
     * bukan berdasarkan bold (<strong>/<b>), agar teks bold di dalam paragraf tidak merusak layout.
     *
     * Skema Heading di Editor:
     * - Paragraf (<p>) sebelum Heading pertama -> Teks pengantar (.sejarah-intro)
     * - H1 (atau H2 jika tidak ada H1)         -> Badge / kotak periode (.sejarah-period-label)
     * - H2 (atau H3/H4 di bawahnya)            -> Subjudul tebal periode (.sejarah-period-heading)
     * - Paragraf (<p>) di bawahnya             -> Isi penjelasan periode (.sejarah-period-text)
     */
    private function parseSejarahTimeline(string $html): array
    {
        if (trim($html) === '') {
            return ['custom_title' => '', 'intro' => '', 'periods' => []];
        }

        // Bersihkan baris Source/Sumber di bagian paling bawah
        $cleanHtml = preg_replace('/<p[^>]*>\s*(?:<em>)?\s*(?:Source|Sumber)\s*:.*?<\/p>/isu', '', $html) ?? $html;

        $h1Count = preg_match_all('/<h1\b[^>]*>.*?<\/h1>/isu', $cleanHtml);
        $h2Count = preg_match_all('/<h2\b[^>]*>.*?<\/h2>/isu', $cleanHtml);
        $h3Count = preg_match_all('/<h3\b[^>]*>.*?<\/h3>/isu', $cleanHtml);
        $h4Count = preg_match_all('/<h4\b[^>]*>.*?<\/h4>/isu', $cleanHtml);

        $customTitle = '';
        $badgeTag = null;
        $subTagRegex = null;

        // Jika ada 1 H1 di paling atas diikuti oleh H2 (sebagai badge) dan H3 (sebagai subjudul)
        if ($h1Count === 1 && $h2Count >= 1 && $h3Count >= 1 && preg_match('/^\s*<h1\b[^>]*>(.*?)<\/h1>(.*)$/isu', $cleanHtml, $tm)) {
            $customTitle = $this->cleanPlainText($tm[1]);
            $cleanHtml = $tm[2];
            $badgeTag = 'h2';
            $subTagRegex = 'h[34]';
        } elseif ($h1Count >= 1) {
            // Skema utama: H1 = Badge Periode, H2/H3 = Subjudul Lembaga
            $badgeTag = 'h1';
            $subTagRegex = 'h[234]';
        } elseif ($h2Count >= 1) {
            // Alternatif: H2 = Badge Periode, H3/H4 = Subjudul Lembaga
            $badgeTag = 'h2';
            $subTagRegex = 'h[34]';
        } elseif ($h3Count >= 1) {
            $badgeTag = 'h3';
            $subTagRegex = 'h4';
        } elseif ($h4Count >= 1) {
            $badgeTag = 'h4';
            $subTagRegex = null;
        }

        if ($badgeTag === null) {
            return ['custom_title' => $customTitle, 'intro' => '', 'periods' => []];
        }

        $parts = preg_split('/<' . $badgeTag . '\b[^>]*>(.*?)<\/' . $badgeTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);

        $periods = [];
        $intro = '';

        if (is_array($parts) && count($parts) >= 3) {
            $intro = $this->cleanPlainText($parts[0]);

            for ($i = 1; $i < count($parts); $i += 2) {
                $rawLabel = $this->cleanPlainText($parts[$i]);
                $bodyHtml = $parts[$i + 1] ?? '';

                $heading = '';
                if ($subTagRegex !== null && preg_match('/^(.*?)<(' . $subTagRegex . ')\b[^>]*>(.*?)<\/\2>(.*)$/isu', $bodyHtml, $hm)) {
                    // Jika sebelum subheading belum ada teks isi, ambil sebagai subjudul periode
                    if ($this->cleanPlainText($hm[1]) === '') {
                        $heading = $this->cleanPlainText($hm[3]);
                        $bodyHtml = $hm[4];
                    }
                }

                $text = $this->cleanPlainText($bodyHtml);

                $label = $rawLabel;
                if (preg_match('/^\d{4}\s*[-–—\/]\s*\d{4}$/', $label)) {
                    $label = 'Tahun ' . $label;
                }

                if ($label !== '' && ($text !== '' || $heading !== '')) {
                    $periods[] = [
                        'label' => $label,
                        'heading' => $heading,
                        'text' => $text,
                    ];
                }
            }
        }

        return [
            'custom_title' => $customTitle,
            'intro' => $intro,
            'periods' => $periods,
        ];
    }

    /**
     * 2. Visi & Misi: membaca route dari Menu Visi & Misi (#53), lalu memetakan isinya
     * ke dalam struktur kartu navy (.vm-navy-card & .vm-gold-pill) berdasarkan Heading (H1, H2, H3),
     * bukan berdasarkan bold (<strong>/<b>).
     *
     * Skema Heading di Editor:
     * - H1 Pertama (misal: "Visi")                 -> Kartu Navy 1 (.vm-gold-pill)
     *   - H2 di bawahnya (atau <p> pertama)        -> Kalimat Kutipan Visi (.vm-visi-quote)
     *   - Paragraf (<p>) lainnya                   -> Deskripsi Penjelasan Visi (.vm-visi-desc)
     * - H1 Berikutnya (misal: "MISI", "TUJUAN STRATEGIS", "SASARAN STRATEGIS")
     *                                              -> Blok seksi di dalam Kartu Navy 2 (.vm-block-title)
     *   - Paragraf (<p>)                           -> Teks penjelasan blok (.vm-block-intro)
     *   - H2 / H3 di dalam blok                    -> Kalimat highlight tebal di dalam blok
     *   - Numbered List (<ol>) / Bullet List (<ul>)-> Daftar butir (.vm-ordered-list / .vm-bullet-list)
     */
    private function getVisiMisiData(): array
    {
        $section = $this->resolveFromMenuRoute(53, ['visi & misi', 'visi dan misi', 'visi misi']);
        $html = $section['content_html'];

        $parsed = $this->parseVisiMisiHeadings($html);

        return array_merge($section, $parsed);
    }

    private function parseVisiMisiHeadings(string $html): array
    {
        $emptyResult = [
            'parsed' => false,
            'visi' => [
                'badge' => '',
                'statement' => '',
                'description' => '',
                'source' => '',
            ],
            'strategis_badge' => '',
            'blocks' => [],
        ];

        if (trim($html) === '') {
            return $emptyResult;
        }

        $source = '';
        if (preg_match('/<p[^>]*>\s*(?:<em>)?\s*(?:Source|Sumber)\s*:\s*(.*?)(?:<\/em>)?\s*<\/p>/isu', $html, $sm)) {
            $sourceText = $this->cleanPlainText($sm[1]);
            if ($sourceText !== '') {
                $source = 'Sumber: ' . $sourceText;
            }
        }

        $cleanHtml = preg_replace('/<p[^>]*>\s*(?:<em>)?\s*(?:Source|Sumber)\s*:.*?<\/p>/isu', '', $html) ?? $html;

        $h1Count = preg_match_all('/<h1\b[^>]*>.*?<\/h1>/isu', $cleanHtml);
        $h2Count = preg_match_all('/<h2\b[^>]*>.*?<\/h2>/isu', $cleanHtml);
        $h3Count = preg_match_all('/<h3\b[^>]*>.*?<\/h3>/isu', $cleanHtml);

        $mainTag = null;
        $subTagRegex = null;

        if ($h1Count >= 1) {
            $mainTag = 'h1';
            $subTagRegex = 'h[234]';
        } elseif ($h2Count >= 1) {
            $mainTag = 'h2';
            $subTagRegex = 'h[34]';
        } elseif ($h3Count >= 1) {
            $mainTag = 'h3';
            $subTagRegex = 'h4';
        }

        if ($mainTag === null) {
            return $emptyResult;
        }

        $parts = preg_split('/<' . $mainTag . '\b[^>]*>(.*?)<\/' . $mainTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts) || count($parts) < 3) {
            return $emptyResult;
        }

        $preIntro = $this->cleanPlainText($parts[0]);
        $firstHeading = $this->cleanPlainText($parts[1]);
        $firstBody = $parts[2] ?? '';

        $visiBadge = $firstHeading;
        $visiStatement = '';
        $visiDescParts = [];

        if ($preIntro !== '') {
            $visiDescParts[] = $preIntro;
        }

        if ($subTagRegex !== null && preg_match('/^(.*?)<(' . $subTagRegex . ')\b[^>]*>(.*?)<\/\2>(.*)$/isu', $firstBody, $vhm)) {
            $beforeSub = $this->cleanPlainText($vhm[1]);
            if ($beforeSub !== '') {
                $visiDescParts[] = $beforeSub;
            }
            $visiStatement = $this->cleanPlainText($vhm[3]);
            $afterSub = $this->cleanPlainText($vhm[4]);
            if ($afterSub !== '') {
                $visiDescParts[] = $afterSub;
            }
        } else {
            if (preg_match_all('/<p\b[^>]*>(.*?)<\/p>/isu', $firstBody, $vpMatches)) {
                foreach ($vpMatches[1] as $vp) {
                    $t = $this->cleanPlainText($vp);
                    if ($t === '') {
                        continue;
                    }
                    if ($visiStatement === '') {
                        $visiStatement = $t;
                    } else {
                        $visiDescParts[] = $t;
                    }
                }
            } else {
                $visiStatement = $this->cleanPlainText($firstBody);
            }
        }

        $visiDescription = implode(' ', $visiDescParts);

        $strategisBadge = '';
        $blocks = [];

        if (count($parts) === 5 && $mainTag === 'h1' && preg_match('/<h2\b/i', $parts[4])) {
            $strategisBadge = $this->cleanPlainText($parts[3]);
            $subParts = preg_split('/<h2\b[^>]*>(.*?)<\/h2>/isu', $parts[4], -1, PREG_SPLIT_DELIM_CAPTURE);
            if (is_array($subParts) && count($subParts) >= 3) {
                for ($j = 1; $j < count($subParts); $j += 2) {
                    $bTitle = $this->cleanPlainText($subParts[$j]);
                    $bNodes = $this->extractVisiMisiBlockNodes($subParts[$j + 1] ?? '', 'h[34]');
                    if ($bTitle !== '' || ! empty($bNodes)) {
                        $blocks[] = [
                            'title' => $bTitle,
                            'nodes' => $bNodes,
                        ];
                    }
                }
            }
        } else {
            for ($i = 3; $i < count($parts); $i += 2) {
                $bTitle = $this->cleanPlainText($parts[$i]);
                $bBody = $parts[$i + 1] ?? '';
                $bNodes = $this->extractVisiMisiBlockNodes($bBody, $subTagRegex);

                if ($bTitle !== '' || ! empty($bNodes)) {
                    $blocks[] = [
                        'title' => $bTitle,
                        'nodes' => $bNodes,
                    ];
                }
            }

            $blockTitles = array_values(array_filter(array_column($blocks, 'title')));
            $strategisBadge = implode(' & ', $blockTitles);
        }

        return [
            'parsed' => $visiStatement !== '' || ! empty($blocks),
            'visi' => [
                'badge' => $visiBadge,
                'statement' => $visiStatement !== '' ? ('“' . trim($visiStatement, '“”"') . '”') : '',
                'description' => $visiDescription,
                'source' => $source,
            ],
            'strategis_badge' => $strategisBadge,
            'blocks' => $blocks,
        ];
    }

    private function extractVisiMisiBlockNodes(string $html, ?string $highlightTagRegex): array
    {
        $nodes = [];
        $tagPattern = $highlightTagRegex !== null ? ('(?:' . $highlightTagRegex . '|ol|ul|p)') : '(?:ol|ul|p)';

        if (preg_match_all('/<(' . $tagPattern . ')\b[^>]*>(.*?)<\/\1>/isu', $html, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $tag = strtolower($m[1]);
                $inner = $m[2];

                if ($tag === 'ol' || $tag === 'ul') {
                    $items = [];
                    if (preg_match_all('/<li\b[^>]*>(.*?)<\/li>/isu', $inner, $liMatches)) {
                        foreach ($liMatches[1] as $li) {
                            $itemText = $this->cleanPlainText($li);
                            if ($itemText !== '') {
                                $items[] = $itemText;
                            }
                        }
                    }
                    if (! empty($items)) {
                        $nodes[] = [
                            'type' => $tag,
                            'items' => $items,
                        ];
                    }
                } elseif (str_starts_with($tag, 'h')) {
                    $text = $this->cleanPlainText($inner);
                    if ($text !== '') {
                        $nodes[] = [
                            'type' => 'highlight',
                            'text' => $text,
                        ];
                    }
                } else {
                    $text = $this->cleanPlainText($inner);
                    if ($text !== '') {
                        $nodes[] = [
                            'type' => 'p',
                            'text' => $text,
                        ];
                    }
                }
            }
        }

        return $nodes;
    }

    /**
     * 3. Tugas dan Fungsi: membaca route dari tabel `menu` (#52 - Tusi, route: /berita/tugas-pokok-dan-fungsi-bapeten-113723),
     * lalu memetakan isinya ke dalam struktur seksi (.tf-section, .tf-section-heading, .tf-ordered-list)
     * berdasarkan Heading (H1, H2, H3) dan bukan berdasarkan bold (<strong>/<b>).
     */
    private function getTugasFungsiData(): array
    {
        $section = $this->resolveFromMenuRoute(52, ['tusi', 'tugas dan fungsi', 'tugas pokok dan fungsi']);
        $html = $section['content_html'];

        $parsed = $this->parseTugasFungsiHeadings($html);

        return array_merge($section, $parsed);
    }

    private function parseTugasFungsiHeadings(string $html): array
    {
        if (trim($html) === '') {
            return [
                'parsed' => false,
                'intro' => '',
                'sections' => [],
                'sumber' => '',
            ];
        }

        $sumber = '';
        if (preg_match('/<p[^>]*>\s*(?:<em>)?\s*(?:Sumber|Source)\s*:\s*(.*?)(?:<\/em>)?\s*<\/p>/isu', $html, $sm)) {
            $sumber = $this->cleanPlainText($sm[1]);
        }

        $cleanHtml = preg_replace('/<p[^>]*>\s*(?:<em>)?\s*(?:Sumber|Source)\s*:.*?<\/p>/isu', '', $html) ?? $html;

        $h1Count = preg_match_all('/<h1\b[^>]*>.*?<\/h1>/isu', $cleanHtml);
        $h2Count = preg_match_all('/<h2\b[^>]*>.*?<\/h2>/isu', $cleanHtml);
        $h3Count = preg_match_all('/<h3\b[^>]*>.*?<\/h3>/isu', $cleanHtml);

        $mainTag = null;
        if ($h1Count >= 1) {
            $mainTag = 'h1';
        } elseif ($h2Count >= 1) {
            $mainTag = 'h2';
        } elseif ($h3Count >= 1) {
            $mainTag = 'h3';
        }

        if ($mainTag === null) {
            return [
                'parsed' => false,
                'intro' => '',
                'sections' => [],
                'sumber' => $sumber,
            ];
        }

        $parts = preg_split('/<' . $mainTag . '\b[^>]*>(.*?)<\/' . $mainTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts) || count($parts) < 3) {
            return [
                'parsed' => false,
                'intro' => '',
                'sections' => [],
                'sumber' => $sumber,
            ];
        }

        $intro = $this->cleanPlainText($parts[0]);
        $sections = [];

        for ($i = 1; $i < count($parts); $i += 2) {
            $secTitle = $this->cleanPlainText($parts[$i]);
            $secBody = $parts[$i + 1] ?? '';
            $nodes = $this->extractTugasFungsiSectionNodes($secBody);

            if ($secTitle !== '' || ! empty($nodes)) {
                $sections[] = [
                    'title' => $secTitle,
                    'nodes' => $nodes,
                ];
            }
        }

        return [
            'parsed' => ! empty($sections),
            'intro' => $intro,
            'sections' => $sections,
            'sumber' => $sumber,
        ];
    }

    private function extractTugasFungsiSectionNodes(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $nodes = [];
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="tf-root">' . $html . '</div></body></html>';

        $prev = libxml_use_internal_errors(true);
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $dom->getElementById('tf-root');
        if (! $root) {
            return [];
        }

        $this->collectTugasFungsiDomNodes($root, $nodes);

        return $nodes;
    }

    private function collectTugasFungsiDomNodes(\DOMNode $parent, array &$nodes): void
    {
        foreach ($parent->childNodes as $child) {
            if ($child->nodeType !== XML_ELEMENT_NODE) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if ($tag === 'blockquote' || $tag === 'div') {
                $this->collectTugasFungsiDomNodes($child, $nodes);
                continue;
            }

            if ($tag === 'p' || str_starts_with($tag, 'h')) {
                $text = $this->cleanPlainText($child->textContent ?? '');
                if ($text !== '') {
                    $nodes[] = [
                        'type' => str_starts_with($tag, 'h') ? 'subheading' : 'p',
                        'text' => $text,
                    ];
                }
                continue;
            }

            if ($tag === 'ol' || $tag === 'ul') {
                $items = $this->extractDomListItems($child);
                if (! empty($items)) {
                    $nodes[] = [
                        'type' => $tag,
                        'items' => $items,
                    ];
                }
            }
        }
    }

    private function extractDomListItems(\DOMNode $listNode): array
    {
        $items = [];

        foreach ($listNode->childNodes as $li) {
            if ($li->nodeType !== XML_ELEMENT_NODE || strtolower($li->nodeName) !== 'li') {
                continue;
            }

            $ownTextParts = [];
            $subLists = [];

            foreach ($li->childNodes as $liChild) {
                if ($liChild->nodeType === XML_ELEMENT_NODE) {
                    $cTag = strtolower($liChild->nodeName);
                    if ($cTag === 'ol' || $cTag === 'ul') {
                        $subItems = $this->extractDomListItems($liChild);
                        if (! empty($subItems)) {
                            $subLists[] = [
                                'type' => $cTag,
                                'items' => $subItems,
                            ];
                        }
                        continue;
                    }
                }
                $ownTextParts[] = $liChild->textContent ?? '';
            }

            $text = $this->cleanPlainText(implode(' ', $ownTextParts));
            if ($text !== '' || ! empty($subLists)) {
                $items[] = [
                    'text' => $text,
                    'sub_lists' => $subLists,
                ];
            }
        }

        return $items;
    }

    /**
     * 4. Ruang Lingkup: membaca route dari tabel `menu` (#55 - Lingkup Kegiatan, route: /berita/ruang-lingkup-kegiatan-114129),
     * lalu memetakan isinya ke dalam struktur (.rl-section, .rl-heading, .rl-item, .rl-subheading, .rl-paragraph)
     * berdasarkan Heading (H1, H2, H3) dan bukan berdasarkan bold (<strong>/<b>).
     *
     * Skema Heading di Editor:
     * - H1 (atau H2 jika tidak ada H1) -> Judul Seksi Utama (.rl-heading, misal: LINGKUP KEGIATAN)
     * - Paragraf (<p>) sebelum H2      -> Paragraf Pengantar Seksi (.rl-intro)
     * - H2 (atau H3 di bawahnya)       -> Subjudul Kegiatan (.rl-subheading, misal: Pembuatan Peraturan)
     * - Paragraf (<p>) di bawah H2     -> Isi Penjelasan Kegiatan (.rl-paragraph)
     */
    private function getRuangLingkupData(): array
    {
        $main = $this->resolveFromMenuRoute(55, ['lingkup kegiatan', 'ruang lingkup']);
        $sections = $this->parseRuangLingkupSections($main['content_html']);

        // Tambahkan juga sub-menu di bawah parent = 55 jika memiliki post/konten tersendiri
        $parentId = (int) ($main['menu_id'] ?: 55);
        $childMenus = Menu::query()
            ->where('parent', $parentId)
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        foreach ($childMenus as $child) {
            $post = $this->findPostByMenu($child);
            $childHtml = $post?->konten ?: ($child->content ?: '');
            if (trim(strip_tags((string) $childHtml)) !== '') {
                $sections[] = [
                    'heading' => $post?->judul ?: trim(strip_tags((string) $child->name)),
                    'intro' => $this->cleanPlainText($childHtml),
                    'items' => [],
                ];
            }
        }

        $main['sections'] = $sections;

        return $main;
    }

    private function parseRuangLingkupSections(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $cleanHtml = preg_replace('/<p[^>]*>\s*(?:<em>)?\s*(?:Source|Sumber)\s*:.*?<\/p>/isu', '', $html) ?? $html;

        $h1Count = preg_match_all('/<h1\b[^>]*>.*?<\/h1>/isu', $cleanHtml);
        $h2Count = preg_match_all('/<h2\b[^>]*>.*?<\/h2>/isu', $cleanHtml);
        $h3Count = preg_match_all('/<h3\b[^>]*>.*?<\/h3>/isu', $cleanHtml);

        $mainTag = null;
        $subTagRegex = null;

        if ($h1Count >= 1) {
            $mainTag = 'h1';
            $subTagRegex = 'h[234]';
        } elseif ($h2Count >= 1) {
            $mainTag = 'h2';
            $subTagRegex = 'h[34]';
        } elseif ($h3Count >= 1) {
            $mainTag = 'h3';
            $subTagRegex = 'h4';
        }

        if ($mainTag === null) {
            return [];
        }

        $parts = preg_split('/<' . $mainTag . '\b[^>]*>(.*?)<\/' . $mainTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts) || count($parts) < 3) {
            return [];
        }

        $sections = [];
        $preIntro = $this->cleanPlainText($parts[0]);

        for ($i = 1; $i < count($parts); $i += 2) {
            $secHeading = $this->cleanPlainText($parts[$i]);
            $secBody = $parts[$i + 1] ?? '';

            $introParts = [];
            if ($i === 1 && $preIntro !== '') {
                $introParts[] = $preIntro;
            }

            $items = [];

            if ($subTagRegex !== null && preg_match('/<' . $subTagRegex . '\b/i', $secBody)) {
                $subParts = preg_split('/<(' . $subTagRegex . ')\b[^>]*>(.*?)<\/\1>/isu', $secBody, -1, PREG_SPLIT_DELIM_CAPTURE);
                if (is_array($subParts)) {
                    $beforeFirstSub = $this->extractParagraphsFromHtml($subParts[0] ?? '');
                    foreach ($beforeFirstSub as $pText) {
                        $introParts[] = $pText;
                    }

                    // Karena regex memiliki 2 capture group: tag name ($j) dan isi subheading ($j+1), diikuti body ($j+2)
                    for ($j = 1; $j < count($subParts); $j += 3) {
                        $itemTitle = $this->cleanPlainText($subParts[$j + 1] ?? '');
                        $itemBody = $subParts[$j + 2] ?? '';
                        $paragraphs = $this->extractParagraphsFromHtml($itemBody);

                        if ($itemTitle !== '' || ! empty($paragraphs)) {
                            $items[] = [
                                'title' => $itemTitle,
                                'paragraphs' => $paragraphs,
                            ];
                        }
                    }
                }
            } else {
                $bodyParagraphs = $this->extractParagraphsFromHtml($secBody);
                foreach ($bodyParagraphs as $pText) {
                    $introParts[] = $pText;
                }
            }

            if ($secHeading !== '' || ! empty($introParts) || ! empty($items)) {
                $sections[] = [
                    'heading' => $secHeading,
                    'intro' => implode(' ', $introParts),
                    'items' => $items,
                ];
            }
        }

        return $sections;
    }

    private function extractParagraphsFromHtml(string $html): array
    {
        $paragraphs = [];
        if (preg_match_all('/<p\b[^>]*>(.*?)<\/p>/isu', $html, $pMatches)) {
            foreach ($pMatches[1] as $pInner) {
                $trimmed = trim(preg_replace('/<img[^>]*>/i', '', $pInner) ?? $pInner);
                $text = $this->cleanPlainText($trimmed);
                if ($text !== '') {
                    $paragraphs[] = $text;
                }
            }
        } else {
            $trimmed = trim(preg_replace('/<img[^>]*>/i', '', $html) ?? $html);
            $text = $this->cleanPlainText($trimmed);
            if ($text !== '') {
                $paragraphs[] = $text;
            }
        }

        return $paragraphs;
    }

    /**
     * 5. Arti Logo: membaca route dari tabel `menu` (#56 - Arti Simbol, route: /berita/arti-simbol-bapeten-114328),
     * lalu memetakan isinya ke dalam struktur (.logo-meaning-layout, .logo-showcase-card, .logo-meaning-card)
     * berdasarkan Heading (H1, H2, H3) + Paragraf (<p>), dengan fallback <ol><li>.
     *
     * Skema Heading di Editor:
     * - H1 (atau H2)     -> Judul Kartu Makna Logo (.logo-meaning-title)
     * - Paragraf (<p>)   -> Isi Penjelasan Makna Logo (.logo-meaning-desc)
     */
    private function getArtiLogoData(): array
    {
        $section = $this->resolveFromMenuRoute(56, ['arti simbol', 'arti logo']);
        $html = $section['content_html'];

        $parsed = $this->parseArtiLogoItems($html);
        $section['items'] = $parsed['items'];
        if ($parsed['caption'] !== '') {
            $section['caption'] = $parsed['caption'];
        }
        $section['image_url'] = $section['thumbnail_url']
            ?: ($section['image_news_url']
            ?: ($parsed['content_image_url'] ?: asset('assets/img/logo_bapeten.jpg')));

        return $section;
    }

    private function parseArtiLogoItems(string $html): array
    {
        if (trim($html) === '') {
            return ['caption' => '', 'content_image_url' => '', 'items' => []];
        }

        $contentImageUrl = '';
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $imgMatch)) {
            $contentImageUrl = trim($imgMatch[1]);
        }

        $cleanHtml = preg_replace('/<p[^>]*>\s*(?:<em>)?\s*(?:Source|Sumber)\s*:.*?<\/p>/isu', '', $html) ?? $html;

        $h1Count = preg_match_all('/<h1\b[^>]*>.*?<\/h1>/isu', $cleanHtml);
        $h2Count = preg_match_all('/<h2\b[^>]*>.*?<\/h2>/isu', $cleanHtml);
        $h3Count = preg_match_all('/<h3\b[^>]*>.*?<\/h3>/isu', $cleanHtml);

        $caption = '';
        $itemTag = null;

        // Jika ada 1 H1 di paling atas sebagai judul/caption diikuti beberapa H2 sebagai kartu makna
        if ($h1Count === 1 && $h2Count >= 2 && preg_match('/^\s*(?:<p[^>]*>\s*(?:<img[^>]*>\s*)?<\/p>\s*)?<h1\b[^>]*>(.*?)<\/h1>(.*)$/isu', $cleanHtml, $cm)) {
            $caption = trim($this->cleanPlainText($cm[1]), ': ');
            $cleanHtml = $cm[2];
            $itemTag = 'h2';
        } elseif ($h1Count >= 1) {
            $itemTag = 'h1';
        } elseif ($h2Count >= 1) {
            $itemTag = 'h2';
        } elseif ($h3Count >= 1) {
            $itemTag = 'h3';
        }

        $items = [];

        if ($itemTag !== null) {
            $parts = preg_split('/<' . $itemTag . '\b[^>]*>(.*?)<\/' . $itemTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
            if (is_array($parts) && count($parts) >= 3) {
                for ($i = 1; $i < count($parts); $i += 2) {
                    $title = trim($this->cleanPlainText($parts[$i]), ': ');
                    $paragraphs = $this->extractParagraphsFromHtml($parts[$i + 1] ?? '');
                    $desc = implode(' ', $paragraphs);

                    if ($title !== '' && $desc !== '') {
                        $items[] = [
                            'title' => $title,
                            'desc' => $desc,
                        ];
                    }
                }
            }
        }

        // Fallback jika konten menggunakan daftar <ol><li>
        if (empty($items) && preg_match('/<ol[^>]*>(.*?)<\/ol>/isu', $cleanHtml, $olm)) {
            if (preg_match_all('/<li[^>]*>(.*?)<\/li>/isu', $olm[1], $liMatches)) {
                foreach ($liMatches[1] as $li) {
                    $text = $this->cleanPlainText($li);
                    $title = '';

                    if (str_contains($text, ':')) {
                        [$candidate, $rest] = array_map('trim', explode(':', $text, 2));
                        if (mb_strlen($candidate) <= 60 && $rest !== '') {
                            $title = mb_strtoupper($candidate, 'UTF-8');
                            $text = $rest;
                        }
                    }

                    if ($title === '') {
                        $words = preg_split('/\s+/', $text);
                        $title = mb_strtoupper(implode(' ', array_slice($words ?: [], 0, 3)), 'UTF-8');
                    }

                    $items[] = [
                        'title' => $title,
                        'desc' => $text,
                    ];
                }
            }
        }

        return [
            'caption' => $caption,
            'content_image_url' => $contentImageUrl,
            'items' => $items,
        ];
    }

    /**
     * 6. Program Prioritas: membaca route dari Menu Program Prioritas (#57) dan sub-menunya (#97, #98, #99),
     * lalu memetakan isinya ke dalam kartu (.pp-outer-card, .pp-national-card).
     */
    private function getProgramPrioritasData(): array
    {
        $main = $this->resolveFromMenuRoute(57, ['program prioritas']);
        $parentId = (int) ($main['menu_id'] ?: 57);

        $childMenus = Menu::query()
            ->where('parent', $parentId)
            ->where('is_active', 1)
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $items = [];
        foreach ($childMenus as $child) {
            $post = $this->findPostByMenu($child);
            $html = $post?->konten ?: ($child->content ?: '');

            if (trim(strip_tags((string) $html)) !== '') {
                $normalized = $this->normalizeContentHtml((string) $html);
                $items[] = [
                    'id' => $post?->id,
                    'menu_id' => $child->id,
                    'menu_route' => $child->route,
                    'short_label' => trim(strip_tags((string) $child->name)),
                    'title' => $post?->judul ?: trim(strip_tags((string) $child->name)),
                    'slug' => $post?->url ?? '',
                    'content_html' => $normalized,
                    'parsed_blocks' => $this->parseProgramPrioritasBlocks($normalized),
                ];
            }
        }

        return [
            'main' => $main,
            'items' => $items,
        ];
    }

    private function parseProgramPrioritasBlocks(string $html): array
    {
        $cleanHtml = preg_replace('/<img[^>]*>/i', '', $html) ?? $html;

        $paragraphs = [];
        if (preg_match_all('/<p[^>]*>(.*?)<\/p>/isu', $cleanHtml, $pm)) {
            foreach ($pm[1] as $p) {
                $t = $this->cleanPlainText($p);
                if ($t !== '') {
                    $paragraphs[] = $t;
                }
            }
        }

        return [
            'intro' => $paragraphs[0] ?? '',
            'summary' => $paragraphs[1] ?? '',
        ];
    }

    /**
     * Mengambil post dari database berdasarkan `route` yang dimasukkan user pada tabel `menu`.
     */
    public function resolveFromMenuRoute(int $defaultMenuId, array $menuNameAliases = []): array
    {
        $menu = $this->findMenuRecord($defaultMenuId, $menuNameAliases);
        $post = $this->findPostByMenu($menu);

        $rawHtml = $post?->konten ?: ($menu?->content ?: '');

        return [
            'id' => $post?->id,
            'menu_id' => $menu?->id ?? $defaultMenuId,
            'menu_route' => $menu?->route ?? '',
            'title' => $post?->judul ?: ($menu ? trim(strip_tags((string) $menu->name)) : ''),
            'slug' => $post?->url ?? '',
            'thumbnail_url' => ! empty($post?->thumbnail) ? $post->thumbnail_url : null,
            'image_news_url' => ! empty($post?->image_news) ? $post->image_news_url : null,
            'content_html' => $this->normalizeContentHtml((string) $rawHtml),
            'updated_at' => $post?->updated_at,
        ];
    }

    private function findMenuRecord(int $defaultMenuId, array $aliases = []): ?Menu
    {
        $menu = Menu::find($defaultMenuId);
        if ($menu) {
            return $menu;
        }

        if (! empty($aliases)) {
            $lowerAliases = array_map('strtolower', $aliases);

            return Menu::query()
                ->where('type', '2')
                ->whereIn(DB::raw('LOWER(TRIM(name))'), $lowerAliases)
                ->orderByDesc('is_active')
                ->orderByDesc('id')
                ->first();
        }

        return null;
    }

    private function findPostByMenu(?Menu $menu): ?Post
    {
        if (! $menu) {
            return null;
        }

        $extracted = $this->extractSlugOrIdFromRoute($menu->route);
        if ($extracted !== null) {
            $post = Post::query()
                ->where(function ($q) use ($extracted) {
                    if ($extracted['slug'] !== '') {
                        $q->where('url', $extracted['slug']);
                    }
                    if ($extracted['id'] !== null) {
                        $q->orWhere('id', $extracted['id']);
                    }
                })
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->first();

            if ($post) {
                return $post;
            }
        }

        return Post::query()
            ->where('menu_id', $menu->id)
            ->where('status_id', 1)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();
    }

    private function extractSlugOrIdFromRoute(?string $route): ?array
    {
        $trimmed = trim((string) $route);
        if ($trimmed === '' || $trimmed === '#' || str_starts_with($trimmed, '/profil')) {
            return null;
        }

        if (preg_match('#/berita/(\d+)/([^/?\#]+)#i', $trimmed, $m)) {
            return [
                'id' => (int) $m[1],
                'slug' => trim($m[2]),
            ];
        }

        if (preg_match('#/berita/([^/?\#]+)#i', $trimmed, $m)) {
            $segment = trim($m[1]);

            return [
                'id' => is_numeric($segment) ? (int) $segment : null,
                'slug' => $segment,
            ];
        }

        if (! str_contains($trimmed, '/') && ! str_starts_with($trimmed, 'http')) {
            return [
                'id' => is_numeric($trimmed) ? (int) $trimmed : null,
                'slug' => $trimmed,
            ];
        }

        return null;
    }

    private function cleanPlainText(string $html): string
    {
        $decoded = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');
        $normalized = preg_replace('/\s+/u', ' ', $decoded) ?? $decoded;

        return trim($normalized);
    }

    private function normalizeEditorBoldTags(string $html): string
    {
        $normalized = preg_replace('/<span[^>]*style="[^"]*font-weight\s*:\s*(?:bold|[6789]00)[^"]*"[^>]*>(.*?)<\/span>/isu', '<strong>$1</strong>', $html) ?? $html;
        $normalized = preg_replace('/<\s*(?:strong|b)(?:\s+[^>]*)?>(.*?)<\s*\/\s*(?:strong|b)\s*>/isu', '<strong>$1</strong>', $normalized) ?? $normalized;
        $normalized = preg_replace_callback('/<strong>(.*?)<\/strong>/isu', function (array $m): string {
            $inner = trim(strip_tags($m[1]));

            return $inner !== '' ? '<strong>' . $inner . '</strong>' : '';
        }, $normalized) ?? $normalized;

        return $normalized;
    }

    public function normalizeContentHtml(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $normalized = preg_replace(
            '#https?://(?:127\.0\.0\.1|localhost)(?::\d+)?/uploads/#i',
            '/uploads/',
            $html
        ) ?? $html;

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
