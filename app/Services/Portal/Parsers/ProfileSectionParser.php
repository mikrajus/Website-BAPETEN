<?php

namespace App\Services\Portal\Parsers;

use App\Support\PortalHtml;
use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Kumpulan parser terstruktur untuk seluruh tab halaman Profil (/profil).
 * Seluruh pemrosesan HTML berpegang pada struktur Heading (H1-H4) & DOM tanpa regex berulang.
 */
class ProfileSectionParser
{
    /**
     * 1. Sejarah: memetakan timeline periode (custom_title, intro, periods[]).
     */
    public function parseSejarah(string $html): array
    {
        if (trim($html) === '') {
            return ['custom_title' => '', 'intro' => '', 'periods' => []];
        }

        $cleanHtml = PortalHtml::extractSourceNote($html)['html'];
        $hierarchy = PortalHtml::detectHeadingHierarchy($cleanHtml);
        $counts = $hierarchy['counts'];

        $customTitle = '';
        $badgeTag = $hierarchy['main'];
        $subTagRegex = $hierarchy['sub'];

        if ($counts['h1'] === 1 && $counts['h2'] >= 1 && $counts['h3'] >= 1
            && preg_match('/^\s*<h1\b[^>]*>(.*?)<\/h1>(.*)$/isu', $cleanHtml, $tm)
        ) {
            $customTitle = PortalHtml::plainText($tm[1]);
            $cleanHtml = $tm[2];
            $badgeTag = 'h2';
            $subTagRegex = 'h[34]';
        }

        if ($badgeTag === null) {
            return ['custom_title' => $customTitle, 'intro' => '', 'periods' => []];
        }

        $parts = preg_split('/<' . $badgeTag . '\b[^>]*>(.*?)<\/' . $badgeTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts) || count($parts) < 3) {
            return ['custom_title' => $customTitle, 'intro' => '', 'periods' => []];
        }

        $intro = PortalHtml::plainText($parts[0]);
        $periods = [];

        for ($i = 1, $total = count($parts); $i < $total; $i += 2) {
            $label = PortalHtml::plainText($parts[$i]);
            $bodyHtml = $parts[$i + 1] ?? '';

            $heading = '';
            if ($subTagRegex !== null && preg_match('/^(.*?)<(' . $subTagRegex . ')\b[^>]*>(.*?)<\/\2>(.*)$/isu', $bodyHtml, $hm)) {
                if (PortalHtml::plainText($hm[1]) === '') {
                    $heading = PortalHtml::plainText($hm[3]);
                    $bodyHtml = $hm[4];
                }
            }

            $text = PortalHtml::plainText($bodyHtml);
            if (preg_match('/^\d{4}\s*[-–—\/]\s*\d{4}$/', $label)) {
                $label = __('portal.profil.year_prefix') . ' ' . $label;
            }

            if ($label !== '' && ($text !== '' || $heading !== '')) {
                $periods[] = [
                    'label' => $label,
                    'heading' => $heading,
                    'text' => $text,
                ];
            }
        }

        return [
            'custom_title' => $customTitle,
            'intro' => $intro,
            'periods' => $periods,
        ];
    }

    /**
     * 2. Visi & Misi: memetakan kartu Visi dan blok Misi/Strategis.
     */
    public function parseVisiMisi(string $html): array
    {
        $emptyResult = [
            'parsed' => false,
            'visi' => ['badge' => '', 'statement' => '', 'description' => '', 'source' => ''],
            'strategis_badge' => '',
            'blocks' => [],
        ];

        if (trim($html) === '') {
            return $emptyResult;
        }

        $extracted = PortalHtml::extractSourceNote($html);
        $cleanHtml = $extracted['html'];
        $source = $extracted['source'] !== ''
            ? (__('portal.profil.source_prefix') . ' ' . $extracted['source'])
            : '';

        $hierarchy = PortalHtml::detectHeadingHierarchy($cleanHtml);
        $mainTag = $hierarchy['main'];
        $subTagRegex = $hierarchy['sub'];

        if ($mainTag === null || $mainTag === 'h4') {
            return $emptyResult;
        }

        $parts = preg_split('/<' . $mainTag . '\b[^>]*>(.*?)<\/' . $mainTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts) || count($parts) < 3) {
            return $emptyResult;
        }

        $preIntro = PortalHtml::plainText($parts[0]);
        $visiBadge = PortalHtml::plainText($parts[1]);
        $firstBody = $parts[2] ?? '';

        $visiStatement = '';
        $visiDescParts = $preIntro !== '' ? [$preIntro] : [];

        if ($subTagRegex !== null && preg_match('/^(.*?)<(' . $subTagRegex . ')\b[^>]*>(.*?)<\/\2>(.*)$/isu', $firstBody, $vhm)) {
            $beforeSub = PortalHtml::plainText($vhm[1]);
            if ($beforeSub !== '') {
                $visiDescParts[] = $beforeSub;
            }
            $visiStatement = PortalHtml::plainText($vhm[3]);
            $afterSub = PortalHtml::plainText($vhm[4]);
            if ($afterSub !== '') {
                $visiDescParts[] = $afterSub;
            }
        } else {
            $paragraphs = PortalHtml::extractParagraphs($firstBody);
            foreach ($paragraphs as $p) {
                if ($visiStatement === '') {
                    $visiStatement = $p;
                } else {
                    $visiDescParts[] = $p;
                }
            }
        }

        $strategisBadge = '';
        $blocks = [];

        if (count($parts) === 5 && $mainTag === 'h1' && preg_match('/<h2\b/i', $parts[4])) {
            $strategisBadge = PortalHtml::plainText($parts[3]);
            $subParts = preg_split('/<h2\b[^>]*>(.*?)<\/h2>/isu', $parts[4], -1, PREG_SPLIT_DELIM_CAPTURE);
            if (is_array($subParts) && count($subParts) >= 3) {
                for ($j = 1, $subTotal = count($subParts); $j < $subTotal; $j += 2) {
                    $bTitle = PortalHtml::plainText($subParts[$j]);
                    $bNodes = $this->extractVisiMisiBlockNodes($subParts[$j + 1] ?? '', ['h3', 'h4']);
                    if ($bTitle !== '' || ! empty($bNodes)) {
                        $blocks[] = ['title' => $bTitle, 'nodes' => $bNodes];
                    }
                }
            }
        } else {
            $highlightTags = match ($mainTag) {
                'h1' => ['h2', 'h3', 'h4'],
                'h2' => ['h3', 'h4'],
                default => ['h4'],
            };

            for ($i = 3, $total = count($parts); $i < $total; $i += 2) {
                $bTitle = PortalHtml::plainText($parts[$i]);
                $bNodes = $this->extractVisiMisiBlockNodes($parts[$i + 1] ?? '', $highlightTags);
                if ($bTitle !== '' || ! empty($bNodes)) {
                    $blocks[] = ['title' => $bTitle, 'nodes' => $bNodes];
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
                'description' => implode(' ', $visiDescParts),
                'source' => $source,
            ],
            'strategis_badge' => $strategisBadge,
            'blocks' => $blocks,
        ];
    }

    /**
     * 3. Tugas & Fungsi: memetakan seksi dan list bersarang berbasis DOM.
     */
    public function parseTugasFungsi(string $html): array
    {
        if (trim($html) === '') {
            return ['parsed' => false, 'intro' => '', 'sections' => [], 'sumber' => ''];
        }

        $extracted = PortalHtml::extractSourceNote($html);
        $cleanHtml = $extracted['html'];
        $sumber = $extracted['source'];

        $mainTag = PortalHtml::detectHeadingHierarchy($cleanHtml)['main'];
        if ($mainTag === null || $mainTag === 'h4') {
            return ['parsed' => false, 'intro' => '', 'sections' => [], 'sumber' => $sumber];
        }

        $parts = preg_split('/<' . $mainTag . '\b[^>]*>(.*?)<\/' . $mainTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts) || count($parts) < 3) {
            return ['parsed' => false, 'intro' => '', 'sections' => [], 'sumber' => $sumber];
        }

        $intro = PortalHtml::plainText($parts[0]);
        $sections = [];

        for ($i = 1, $total = count($parts); $i < $total; $i += 2) {
            $secTitle = PortalHtml::plainText($parts[$i]);
            $nodes = [];
            $loaded = PortalHtml::loadDomRoot($parts[$i + 1] ?? '');
            if ($loaded !== null) {
                $this->collectTugasFungsiDomNodes($loaded['root'], $nodes);
            }

            if ($secTitle !== '' || ! empty($nodes)) {
                $sections[] = ['title' => $secTitle, 'nodes' => $nodes];
            }
        }

        return [
            'parsed' => ! empty($sections),
            'intro' => $intro,
            'sections' => $sections,
            'sumber' => $sumber,
        ];
    }

    /**
     * 4. Ruang Lingkup: memetakan daftar seksi utama dan butir sub-kegiatan.
     */
    public function parseRuangLingkup(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $cleanHtml = PortalHtml::extractSourceNote($html)['html'];
        $hierarchy = PortalHtml::detectHeadingHierarchy($cleanHtml);
        $mainTag = $hierarchy['main'];
        $subTagRegex = $hierarchy['sub'];

        if ($mainTag === null || $mainTag === 'h4') {
            return [];
        }

        $parts = preg_split('/<' . $mainTag . '\b[^>]*>(.*?)<\/' . $mainTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts) || count($parts) < 3) {
            return [];
        }

        $sections = [];
        $preIntro = PortalHtml::plainText($parts[0]);

        for ($i = 1, $total = count($parts); $i < $total; $i += 2) {
            $secHeading = PortalHtml::plainText($parts[$i]);
            $secBody = $parts[$i + 1] ?? '';

            $introParts = ($i === 1 && $preIntro !== '') ? [$preIntro] : [];
            $items = [];

            if ($subTagRegex !== null && preg_match('/<' . $subTagRegex . '\b/i', $secBody)) {
                $subParts = preg_split('/<(' . $subTagRegex . ')\b[^>]*>(.*?)<\/\1>/isu', $secBody, -1, PREG_SPLIT_DELIM_CAPTURE);
                if (is_array($subParts)) {
                    foreach (PortalHtml::extractParagraphs($subParts[0] ?? '') as $pText) {
                        $introParts[] = $pText;
                    }

                    for ($j = 1, $subTotal = count($subParts); $j < $subTotal; $j += 3) {
                        $itemTitle = PortalHtml::plainText($subParts[$j + 1] ?? '');
                        $paragraphs = PortalHtml::extractParagraphs($subParts[$j + 2] ?? '');

                        if ($itemTitle !== '' || ! empty($paragraphs)) {
                            $items[] = [
                                'title' => $itemTitle,
                                'paragraphs' => $paragraphs,
                            ];
                        }
                    }
                }
            } else {
                foreach (PortalHtml::extractParagraphs($secBody) as $pText) {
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

    /**
     * 5. Arti Logo: memetakan gambar showcase, caption, dan kartu makna simbol.
     */
    public function parseArtiLogo(string $html): array
    {
        if (trim($html) === '') {
            return ['caption' => '', 'content_image_url' => '', 'items' => []];
        }

        $contentImageUrl = PortalHtml::extractFirstSafeImageUrl($html);
        $cleanHtml = PortalHtml::extractSourceNote($html)['html'];
        $hierarchy = PortalHtml::detectHeadingHierarchy($cleanHtml);
        $counts = $hierarchy['counts'];

        $caption = '';
        $itemTag = $hierarchy['main'] !== 'h4' ? $hierarchy['main'] : null;

        if ($counts['h1'] === 1 && $counts['h2'] >= 2
            && preg_match('/^\s*(?:<p[^>]*>\s*(?:<img[^>]*>\s*)?<\/p>\s*)?<h1\b[^>]*>(.*?)<\/h1>(.*)$/isu', $cleanHtml, $cm)
        ) {
            $caption = trim(PortalHtml::plainText($cm[1]), ': ');
            $cleanHtml = $cm[2];
            $itemTag = 'h2';
        }

        $items = [];
        if ($itemTag !== null) {
            $parts = preg_split('/<' . $itemTag . '\b[^>]*>(.*?)<\/' . $itemTag . '>/isu', $cleanHtml, -1, PREG_SPLIT_DELIM_CAPTURE);
            if (is_array($parts) && count($parts) >= 3) {
                for ($i = 1, $total = count($parts); $i < $total; $i += 2) {
                    $title = trim(PortalHtml::plainText($parts[$i]), ': ');
                    $desc = implode(' ', PortalHtml::extractParagraphs($parts[$i + 1] ?? ''));
                    if ($title !== '' && $desc !== '') {
                        $items[] = ['title' => $title, 'desc' => $desc];
                    }
                }
            }
        }

        if (empty($items) && preg_match('/<ol[^>]*>(.*?)<\/ol>/isu', $cleanHtml, $olm)) {
            if (preg_match_all('/<li[^>]*>(.*?)<\/li>/isu', $olm[1], $liMatches)) {
                foreach ($liMatches[1] as $li) {
                    $text = PortalHtml::plainText($li);
                    if ($text === '') {
                        continue;
                    }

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

                    $items[] = ['title' => $title, 'desc' => $text];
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
     * 6. Program Prioritas: memetakan H1 (section), H2 (judul kartu), dan P/H3/list (isi kartu).
     */
    public function parseProgramPrioritas(string $html): array
    {
        $empty = ['parsed' => false, 'intro' => [], 'sections' => [], 'source' => ''];
        $loaded = PortalHtml::loadDomRoot($html);
        if ($loaded === null) {
            return $empty;
        }

        $flatNodes = [];
        $this->collectProgramPrioritasNodes($loaded['root'], $flatNodes, $loaded['dom']);

        $hasHeading = false;
        $lastNonEmptyIdx = null;
        foreach ($flatNodes as $idx => $node) {
            if (in_array($node['tag'], ['h1', 'h2'], true) && $node['plain'] !== '') {
                $hasHeading = true;
            }
            if ($node['plain'] !== '' || ! empty($node['list_items'])) {
                $lastNonEmptyIdx = $idx;
            }
        }

        if (! $hasHeading) {
            return $empty;
        }

        $intro = [];
        $sections = [];
        $source = '';
        $secIdx = null;
        $cardIdx = null;
        $focusIdx = null;

        foreach ($flatNodes as $idx => $node) {
            $tag = $node['tag'];
            $plain = $node['plain'];

            if ($tag === 'h1') {
                if ($plain === '') {
                    continue;
                }
                $sections[] = ['label' => $plain, 'intro' => [], 'cards' => []];
                $secIdx = count($sections) - 1;
                $cardIdx = null;
                $focusIdx = null;
                continue;
            }

            if ($tag === 'h2') {
                if ($plain === '') {
                    continue;
                }
                if ($secIdx === null) {
                    $sections[] = ['label' => '', 'intro' => [], 'cards' => []];
                    $secIdx = 0;
                }
                $sections[$secIdx]['cards'][] = ['title' => $plain, 'blocks' => []];
                $cardIdx = count($sections[$secIdx]['cards']) - 1;
                $focusIdx = null;
                continue;
            }

            if ($tag === 'h3' || $tag === 'h4') {
                if ($plain === '' || $secIdx === null) {
                    continue;
                }
                if ($cardIdx !== null) {
                    $sections[$secIdx]['cards'][$cardIdx]['blocks'][] = [
                        'type' => 'focus',
                        'title' => $plain,
                        'paragraphs' => [],
                    ];
                    $focusIdx = count($sections[$secIdx]['cards'][$cardIdx]['blocks']) - 1;
                } else {
                    $sections[$secIdx]['cards'][] = ['title' => $plain, 'blocks' => []];
                    $cardIdx = count($sections[$secIdx]['cards']) - 1;
                    $focusIdx = null;
                }
                continue;
            }

            if ($tag === 'ul' || $tag === 'ol') {
                $listItems = $node['list_items'] ?? [];
                if (! empty($listItems) && $secIdx !== null && $cardIdx !== null) {
                    $sections[$secIdx]['cards'][$cardIdx]['blocks'][] = [
                        'type' => 'list',
                        'ordered' => $tag === 'ol',
                        'items' => $listItems,
                    ];
                    $focusIdx = null;
                }
                continue;
            }

            if ($plain === '') {
                continue;
            }

            if ($idx === $lastNonEmptyIdx && preg_match('/^(?:sumber|source)\s*:/iu', $plain)) {
                $source = $plain;
                continue;
            }

            $inlineHtml = $node['inline_html'] !== '' ? $node['inline_html'] : e($plain);

            if ($secIdx === null) {
                $intro[] = $inlineHtml;
            } elseif ($cardIdx === null) {
                $sections[$secIdx]['intro'][] = $inlineHtml;
            } elseif ($focusIdx !== null) {
                $sections[$secIdx]['cards'][$cardIdx]['blocks'][$focusIdx]['paragraphs'][] = $inlineHtml;
            } else {
                $sections[$secIdx]['cards'][$cardIdx]['blocks'][] = [
                    'type' => 'p',
                    'html' => $inlineHtml,
                ];
            }
        }

        $sections = array_values(array_filter(
            $sections,
            static fn (array $sec): bool => $sec['label'] !== '' || ! empty($sec['intro']) || ! empty($sec['cards'])
        ));

        return empty($sections) ? $empty : [
            'parsed' => true,
            'intro' => $intro,
            'sections' => $sections,
            'source' => $source,
        ];
    }

    /**
     * Memformat judul berita menjadi label poin bernomor Romawi (misal: "I. ARAH KEBIJAKAN BAPETEN")
     * apabila judul belum diawali penomoran Romawi atau angka.
     */
    public function formatRomanPointLabel(string $title, int $position): string
    {
        $trimmed = trim($title);
        if ($trimmed === '') {
            return '';
        }

        if (preg_match('/^(?:[IVXLCDM]+|\d+)\s*[\.\)]\s+/iu', $trimmed)) {
            return $trimmed;
        }

        return $this->toRoman(max(1, $position)) . '. ' . $trimmed;
    }

    /**
     * Memetakan 1 Berita (Post) menjadi 1 Poin Program Prioritas beserta grid kartu di dalamnya.
     *
     * Mendukung fleksibel berbagai gaya penulisan di editor admin:
     * - Heading (H1 / H2 / H3) sebagai judul kartu (.pp-policy-title), dan sub-heading di bawahnya
     *   maupun paragraf bold tunggal (<p><strong>Subfokus</strong></p>) sebagai sub-fokus (.pp-focus-title).
     * - Post legacy tanpa H1-H3 yang menggunakan <p><strong>Subjudul</strong></p> sebagai pemisah kartu.
     * - Post paragraf biasa tanpa subjudul sebagai 1 kartu lebar penuh (.pp-card-full).
     *
     * @return array{
     *     intro: list<string>,
     *     cards: list<array{title: string, blocks: list<array<string, mixed>>}>,
     *     source: string
     * }
     */
    public function parseProgramPrioritasPoint(string $html, string $postTitle = '', string $abstrak = ''): array
    {
        $result = [
            'intro' => [],
            'cards' => [],
            'source' => '',
        ];

        $cleanAbstrak = PortalHtml::plainText($abstrak);
        if ($cleanAbstrak !== '') {
            $result['intro'][] = e($cleanAbstrak);
        }

        $loaded = PortalHtml::loadDomRoot($html);
        if ($loaded === null) {
            return $result;
        }

        $flatNodes = [];
        $this->collectProgramPrioritasNodes($loaded['root'], $flatNodes, $loaded['dom']);
        if (empty($flatNodes)) {
            return $result;
        }

        // Abaikan H1 paling atas jika isinya sama dengan judul berita agar judul poin tidak tampil ganda
        $normPostTitle = strtolower(preg_replace('/^(?:[ivxlcdm]+|\d+)\s*[\.\)]\s+/iu', '', trim($postTitle)) ?? trim($postTitle));
        if ($flatNodes[0]['tag'] === 'h1' && $normPostTitle !== '') {
            $normFirst = strtolower(preg_replace('/^(?:[ivxlcdm]+|\d+)\s*[\.\)]\s+/iu', '', $flatNodes[0]['plain']) ?? $flatNodes[0]['plain']);
            if ($normFirst === $normPostTitle) {
                array_shift($flatNodes);
            }
        }

        $lastNonEmptyIdx = null;
        $tagCounts = ['h1' => 0, 'h2' => 0, 'h3' => 0, 'h4' => 0, 'p_strong' => 0];
        foreach ($flatNodes as $idx => $node) {
            $t = $node['tag'];
            if (isset($tagCounts[$t]) && $node['plain'] !== '') {
                $tagCounts[$t]++;
            } elseif ($t === 'p' && ! empty($node['is_standalone_strong'])) {
                $tagCounts['p_strong']++;
            }
            if ($node['plain'] !== '' || ! empty($node['list_items'])) {
                $lastNonEmptyIdx = $idx;
            }
        }

        $cardMode = null;
        $focusTags = [];
        if ($tagCounts['h1'] >= 1) {
            $cardMode = 'h1';
            $focusTags = ['h2', 'h3', 'h4'];
        } elseif ($tagCounts['h2'] >= 1) {
            $cardMode = 'h2';
            $focusTags = ['h3', 'h4'];
        } elseif ($tagCounts['h3'] >= 1) {
            $cardMode = 'h3';
            $focusTags = ['h4'];
        } elseif ($tagCounts['h4'] >= 1) {
            $cardMode = 'h4';
            $focusTags = [];
        } elseif ($tagCounts['p_strong'] >= 1) {
            $cardMode = 'p_strong';
            $focusTags = [];
        }

        $cardIdx = null;
        $focusIdx = null;

        foreach ($flatNodes as $idx => $node) {
            $tag = $node['tag'];
            $plain = $node['plain'];

            if ($idx === $lastNonEmptyIdx && $tag === 'p' && preg_match('/^(?:sumber|source)\s*:/iu', $plain)) {
                $result['source'] = $plain;
                continue;
            }

            // Pembuat kartu baru
            $isNewCard = ($cardMode !== null && $cardMode !== 'p_strong' && $tag === $cardMode && $plain !== '')
                || ($cardMode === 'p_strong' && $tag === 'p' && ! empty($node['is_standalone_strong']) && $plain !== '');

            if ($isNewCard) {
                $result['cards'][] = [
                    'title' => rtrim($plain, ': '),
                    'blocks' => [],
                ];
                $cardIdx = count($result['cards']) - 1;
                $focusIdx = null;
                continue;
            }

            // Pembuat sub-fokus di dalam kartu (heading lebih kecil ATAU paragraf bold tunggal saat mode heading aktif)
            $isFocusHeading = $cardIdx !== null && $plain !== '' && (
                in_array($tag, $focusTags, true)
                || ($cardMode !== 'p_strong' && $cardMode !== null && $tag === 'p' && ! empty($node['is_standalone_strong']))
            );

            if ($isFocusHeading) {
                $result['cards'][$cardIdx]['blocks'][] = [
                    'type' => 'focus',
                    'title' => rtrim($plain, ': '),
                    'paragraphs' => [],
                ];
                $focusIdx = count($result['cards'][$cardIdx]['blocks']) - 1;
                continue;
            }

            // Daftar bullet / angka
            if ($tag === 'ul' || $tag === 'ol') {
                $listItems = $node['list_items'] ?? [];
                if (empty($listItems)) {
                    continue;
                }
                if ($cardIdx === null) {
                    $result['cards'][] = ['title' => '', 'blocks' => []];
                    $cardIdx = count($result['cards']) - 1;
                }
                $result['cards'][$cardIdx]['blocks'][] = [
                    'type' => 'list',
                    'ordered' => $tag === 'ol',
                    'items' => $listItems,
                ];
                $focusIdx = null;
                continue;
            }

            if ($plain === '') {
                continue;
            }

            $inlineHtml = ($node['inline_html'] ?? '') !== '' ? $node['inline_html'] : e($plain);

            if ($cardIdx === null) {
                if ($cardMode === null) {
                    // Post tanpa heading/subjudul sama sekali -> bungkus seluruh isi ke dalam 1 kartu penuh
                    $result['cards'][] = [
                        'title' => '',
                        'blocks' => [['type' => 'p', 'html' => $inlineHtml]],
                    ];
                    $cardIdx = 0;
                } elseif ($cleanAbstrak === '' || $plain !== $cleanAbstrak) {
                    $result['intro'][] = $inlineHtml;
                }
            } elseif ($focusIdx !== null) {
                $result['cards'][$cardIdx]['blocks'][$focusIdx]['paragraphs'][] = $inlineHtml;
            } else {
                $result['cards'][$cardIdx]['blocks'][] = [
                    'type' => 'p',
                    'html' => $inlineHtml,
                ];
            }
        }

        return $result;
    }

    private function toRoman(int $number): string
    {
        $map = [
            'M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400,
            'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40,
            'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1,
        ];
        $out = '';
        foreach ($map as $roman => $val) {
            while ($number >= $val) {
                $out .= $roman;
                $number -= $val;
            }
        }

        return $out;
    }

    /**
     * Ekstraksi node blok Visi-Misi menggunakan DOMDocument (aman terhadap nested list).
     *
     * @param  list<string>  $highlightTags
     */
    private function extractVisiMisiBlockNodes(string $html, array $highlightTags): array
    {
        $loaded = PortalHtml::loadDomRoot($html);
        if ($loaded === null) {
            return [];
        }

        $nodes = [];
        $this->collectVisiMisiDomNodes($loaded['root'], $highlightTags, $nodes);

        return $nodes;
    }

    /**
     * @param  list<string>  $highlightTags
     */
    private function collectVisiMisiDomNodes(DOMNode $parent, array $highlightTags, array &$nodes): void
    {
        foreach ($parent->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, ['div', 'section', 'article', 'blockquote'], true)) {
                $this->collectVisiMisiDomNodes($child, $highlightTags, $nodes);
                continue;
            }

            if ($tag === 'ol' || $tag === 'ul') {
                $items = [];
                foreach ($child->childNodes as $li) {
                    if (! $li instanceof DOMElement || strtolower($li->nodeName) !== 'li') {
                        continue;
                    }
                    $ownParts = [];
                    $nestedLists = [];
                    foreach ($li->childNodes as $liChild) {
                        if ($liChild instanceof DOMElement && in_array(strtolower($liChild->nodeName), ['ol', 'ul'], true)) {
                            $nestedLists[] = $liChild;
                            continue;
                        }
                        $ownParts[] = $liChild->textContent ?? '';
                    }
                    $itemText = PortalHtml::plainText(implode(' ', $ownParts));
                    if ($itemText !== '') {
                        $items[] = $itemText;
                    }
                    foreach ($nestedLists as $nested) {
                        foreach ($nested->getElementsByTagName('li') as $subLi) {
                            $subText = PortalHtml::plainText($subLi->textContent ?? '');
                            if ($subText !== '') {
                                $items[] = $subText;
                            }
                        }
                    }
                }
                if (! empty($items)) {
                    $nodes[] = ['type' => $tag, 'items' => $items];
                }
                continue;
            }

            if (in_array($tag, $highlightTags, true)) {
                $text = PortalHtml::plainText($child->textContent ?? '');
                if ($text !== '') {
                    $nodes[] = ['type' => 'highlight', 'text' => $text];
                }
                continue;
            }

            if ($tag === 'p' || str_starts_with($tag, 'h')) {
                $text = PortalHtml::plainText($child->textContent ?? '');
                if ($text !== '') {
                    $nodes[] = ['type' => 'p', 'text' => $text];
                }
            }
        }
    }

    private function collectTugasFungsiDomNodes(DOMNode $parent, array &$nodes): void
    {
        foreach ($parent->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if ($tag === 'blockquote' || $tag === 'div') {
                $this->collectTugasFungsiDomNodes($child, $nodes);
                continue;
            }

            if ($tag === 'p' || str_starts_with($tag, 'h')) {
                $text = PortalHtml::plainText($child->textContent ?? '');
                if ($text !== '') {
                    $nodes[] = [
                        'type' => str_starts_with($tag, 'h') ? 'subheading' : 'p',
                        'text' => $text,
                    ];
                }
                continue;
            }

            if ($tag === 'ol' || $tag === 'ul') {
                $items = $this->extractNestedDomListItems($child);
                if (! empty($items)) {
                    $nodes[] = ['type' => $tag, 'items' => $items];
                }
            }
        }
    }

    private function extractNestedDomListItems(DOMNode $listNode): array
    {
        $items = [];

        foreach ($listNode->childNodes as $li) {
            if (! $li instanceof DOMElement || strtolower($li->nodeName) !== 'li') {
                continue;
            }

            $ownTextParts = [];
            $subLists = [];

            foreach ($li->childNodes as $liChild) {
                if ($liChild instanceof DOMElement) {
                    $cTag = strtolower($liChild->nodeName);
                    if ($cTag === 'ol' || $cTag === 'ul') {
                        $subItems = $this->extractNestedDomListItems($liChild);
                        if (! empty($subItems)) {
                            $subLists[] = ['type' => $cTag, 'items' => $subItems];
                        }
                        continue;
                    }
                }
                $ownTextParts[] = $liChild->textContent ?? '';
            }

            $text = PortalHtml::plainText(implode(' ', $ownTextParts));
            if ($text !== '' || ! empty($subLists)) {
                $items[] = ['text' => $text, 'sub_lists' => $subLists];
            }
        }

        return $items;
    }

    private function collectProgramPrioritasNodes(DOMNode $parent, array &$flatNodes, DOMDocument $dom): void
    {
        $blockTags = ['h1', 'h2', 'h3', 'h4', 'p', 'ul', 'ol', 'div', 'section', 'article', 'blockquote'];

        foreach ($parent->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $plain = PortalHtml::plainText((string) $child->textContent);
                if ($plain !== '') {
                    $flatNodes[] = ['tag' => 'p', 'plain' => $plain, 'inline_html' => e($plain)];
                }
                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, ['div', 'section', 'article'], true)) {
                $hasNestedBlock = false;
                foreach ($child->childNodes as $grandChild) {
                    if ($grandChild instanceof DOMElement && in_array(strtolower($grandChild->nodeName), $blockTags, true)) {
                        $hasNestedBlock = true;
                        break;
                    }
                }

                if ($hasNestedBlock) {
                    $this->collectProgramPrioritasNodes($child, $flatNodes, $dom);
                    continue;
                }

                $innerHtml = PortalHtml::innerHtml($child, $dom);
                $plain = PortalHtml::plainText($innerHtml);
                if ($plain !== '') {
                    $flatNodes[] = [
                        'tag' => 'p',
                        'plain' => $plain,
                        'inline_html' => PortalHtml::sanitizeInlineHtml($innerHtml),
                    ];
                }
                continue;
            }

            if ($tag === 'ul' || $tag === 'ol') {
                $listItems = [];
                foreach ($child->childNodes as $li) {
                    if ($li instanceof DOMElement && strtolower($li->nodeName) === 'li') {
                        $liHtml = PortalHtml::innerHtml($li, $dom);
                        if (PortalHtml::plainText($liHtml) !== '') {
                            $listItems[] = PortalHtml::sanitizeInlineHtml($liHtml);
                        }
                    }
                }
                if (! empty($listItems)) {
                    $flatNodes[] = ['tag' => $tag, 'plain' => '', 'list_items' => $listItems];
                }
                continue;
            }

            if (in_array($tag, ['h1', 'h2', 'h3', 'h4', 'p', 'blockquote'], true)) {
                $innerHtml = PortalHtml::innerHtml($child, $dom);
                $plain = PortalHtml::plainText($innerHtml);
                if ($plain !== '') {
                    $isStandaloneStrong = false;
                    if ($tag === 'p' && mb_strlen($plain) <= 140) {
                        $strongNodes = $child->getElementsByTagName('strong');
                        if ($strongNodes->length === 1 && PortalHtml::plainText($strongNodes->item(0)->textContent ?? '') === $plain) {
                            $isStandaloneStrong = true;
                        }
                    }

                    $flatNodes[] = [
                        'tag' => $tag === 'blockquote' ? 'p' : $tag,
                        'plain' => $plain,
                        'inline_html' => PortalHtml::sanitizeInlineHtml($innerHtml),
                        'is_standalone_strong' => $isStandaloneStrong,
                    ];
                }
            }
        }
    }
}
