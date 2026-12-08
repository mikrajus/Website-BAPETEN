<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use DOMDocument;
use DOMElement;
use DOMNode;
use Throwable;

/**
 * Helper untuk membersihkan konten HTML hasil impor situs lama
 * sehingga tidak ada tag HTML yang tampil mentah di halaman.
 */
class Html
{
    /**
     * Tag yang boleh bertahan pada konten yang dirender sebagai HTML.
     *
     * @var array<int, string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'div', 'span', 'section', 'article',
        'strong', 'b', 'em', 'i', 'u', 's', 'small', 'sub', 'sup', 'mark',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'ul', 'ol', 'li', 'dl', 'dt', 'dd',
        'blockquote', 'pre', 'code',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption', 'col', 'colgroup',
        'a', 'img', 'figure', 'figcaption', 'hr', 'abbr', 'cite', 'q', 'time',
    ];

    /**
     * Tag yang dibuang beserta seluruh isinya.
     *
     * @var array<int, string>
     */
    private const STRIPPED_TAGS = ['script', 'style', 'iframe', 'object', 'embed', 'noscript', 'form', 'svg', 'math'];

    /**
     * Atribut yang boleh dipertahankan.
     *
     * @var array<int, string>
     */
    private const ALLOWED_ATTRS = ['href', 'src', 'title', 'alt', 'width', 'height', 'target', 'rel', 'colspan', 'rowspan', 'datetime', 'id', 'class', 'style', 'align', 'valign', 'border', 'cellpadding', 'cellspacing', 'bgcolor'];

    /**
     * Ubah HTML menjadi teks polos: tag dibuang, entity didekode,
     * spasi/baris berlebih dirapatkan.
     */
    public static function plain(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $text = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $html) ?? $html;
        $text = str_replace(['<br>', '<br/>', '<br />', '</p>', '</li>', '</tr>', '</h1>', '</h2>', '</h3>', '</div>'], ' ', $text);
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\x{00A0}/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }

    /**
     * Panjang teks polos, untuk mengecek apakah isi perlu dipotong sebelum ditampilkan.
     */
    public static function panjang(?string $html): int
    {
        return mb_strlen(self::plain($html));
    }

    /**
     * Waktu dalam dua bentuk: absolut untuk tooltip, dan ringkas untuk ditampilkan.
     * Bentuk ringkas memakai bahasa Indonesia agar mudah dipindai sekilas.
     *
     * @return array{absolut: string, relatif: string}
     */
    public static function waktu(?string $datetime, string $format = 'd M Y, H:i'): array
    {
        if (blank($datetime)) {
            return ['absolut' => '-', 'relatif' => '-'];
        }

        try {
            $waktu = CarbonImmutable::parse($datetime);
        } catch (Throwable) {
            return ['absolut' => $datetime, 'relatif' => $datetime];
        }

        $selisih = $waktu->diff(CarbonImmutable::now());
        $langkah = match (true) {
            $selisih->y > 0 => [$selisih->y, 'tahun'],
            $selisih->m > 0 => [$selisih->m, 'bulan'],
            $selisih->d > 0 => [$selisih->d, 'hari'],
            $selisih->h > 0 => [$selisih->h, 'jam'],
            $selisih->i > 0 => [$selisih->i, 'menit'],
            default => [0, 'menit'],
        };

        $relatif = $langkah[0] === 0
            ? 'baru saja'
            : $langkah[0].' '.$langkah[1].($selisih->invert ? ' lagi' : ' lalu');

        return ['absolut' => $waktu->format($format), 'relatif' => $relatif];
    }

    /**
     * Cuplikan teks polos dengan batas karakter, aman untuk dipotong di tengah kata.
     */
    public static function excerpt(?string $html, int $limit = 100, string $end = '...'): string
    {
        $text = self::plain($html);

        if ($limit <= 0 || mb_strlen($text) <= $limit) {
            return $text;
        }

        $cut = mb_substr($text, 0, $limit);
        $lastSpace = mb_strrpos($cut, ' ');

        if ($lastSpace !== false && $lastSpace > 0) {
            $cut = mb_substr($cut, 0, $lastSpace);
        }

        return rtrim($cut).$end;
    }

    /**
     * Ambil ID video YouTube dari berbagai bentuk URL
     * (embed, watch?v=, youtu.be, /v/, shorts) atau ID mentah 11 karakter.
     */
    public static function youtubeId(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $url = trim($url);

        // ID YouTube selalu 11 karakter huruf/angka/-/_.
        if (preg_match('#^[A-Za-z0-9_-]{11}$#', $url) === 1) {
            return $url;
        }

        $pola = [
            '#youtube\.com/embed/([A-Za-z0-9_-]{11})#i',
            '#youtube\.com/watch\?(?:.*&)?v=([A-Za-z0-9_-]{11})#i',
            '#youtube\.com/v/([A-Za-z0-9_-]{11})#i',
            '#youtube\.com/shorts/([A-Za-z0-9_-]{11})#i',
            '#youtu\.be/([A-Za-z0-9_-]{11})#i',
        ];

        foreach ($pola as $p) {
            if (preg_match($p, $url, $cocok) === 1) {
                return $cocok[1];
            }
        }

        return null;
    }

    /**
     * URL thumbnail YouTube, atau null kalau URL bukan video YouTube.
     * Default "mqdefault" (320x180) cukup tajam dan hemat bandwidth.
     */
    public static function youtubeThumb(?string $url, string $kualitas = 'mqdefault'): ?string
    {
        $id = self::youtubeId($url);

        return $id === null ? null : 'https://img.youtube.com/vi/'.$id.'/'.$kualitas.'.jpg';
    }

    /**
     * Normalisasi konten menjadi HTML yang valid dan aman untuk {!! !!}.
     *
     * - tag terlarang & event handler dibuang
     * - atribut di luar allowlist dibuang
     * - <li> yatim dibungkus ke <ul>/<ol>
     * - <b>/<i> diseragamkan ke <strong>/<em>
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        if (! class_exists(DOMDocument::class)) {
            return strip_tags($html);
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);

        $loaded = $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="__root__">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return self::escape(strip_tags($html));
        }

        $root = $document->getElementById('__root__')
            ?? $document->getElementsByTagName('div')->item(0);

        if (! $root instanceof DOMElement) {
            return self::escape(strip_tags($html));
        }

        self::removeForbidden($root);
        self::wrapOrphanListItems($root);

        $output = '';

        foreach (iterator_to_array($root->childNodes) as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * Bersihkan konten yang disimpan pada kolom ringkasan (menjadi teks polos).
     */
    public static function cleanPlain(?string $html): string
    {
        return self::plain($html);
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    private static function removeForbidden(DOMElement $root): void
    {
        foreach (iterator_to_array($root->getElementsByTagName('*')) as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->nodeName);

            if (in_array($tag, self::STRIPPED_TAGS, true)) {
                $node->parentNode?->removeChild($node);

                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Tag tidak dikenal: pertahankan teksnya, buang elemennya.
                self::unwrap($node);

                continue;
            }

            $node = self::normalizeTag($node);
            self::cleanAttributes($node);
        }
    }

    private static function normalizeTag(DOMElement $node): DOMElement
    {
        $replacements = ['b' => 'strong', 'i' => 'em', 'strike' => 's', 'font' => 'span'];

        $replacement = $replacements[strtolower($node->nodeName)] ?? null;

        if ($replacement === null) {
            return $node;
        }

        $document = $node->ownerDocument;

        if (! $document) {
            return $node;
        }

        $new = $document->createElement($replacement);

        foreach ($node->attributes as $attribute) {
            $new->setAttribute($attribute->nodeName, $attribute->nodeValue);
        }

        foreach (iterator_to_array($node->childNodes) as $child) {
            $new->appendChild($child);
        }

        $node->parentNode?->replaceChild($new, $node);

        return $new;
    }

    private static function cleanAttributes(DOMElement $node): void
    {
        foreach (iterator_to_array($node->attributes) as $attribute) {
            $name = strtolower($attribute->nodeName);
            $value = trim($attribute->nodeValue);

            if (str_starts_with($name, 'on') || ! in_array($name, self::ALLOWED_ATTRS, true)) {
                $node->removeAttribute($attribute->nodeName);

                continue;
            }

            if ($value === '' || preg_match('/(javascript|vbscript|data:text\/html)\s*:/i', $value)) {
                $node->removeAttribute($attribute->nodeName);

                continue;
            }

            if ($name === 'style') {
                $cleanedStyle = self::sanitizeInlineStyle($value, strtolower($node->nodeName));
                if ($cleanedStyle === '') {
                    $node->removeAttribute($attribute->nodeName);
                } else {
                    $node->setAttribute('style', $cleanedStyle);
                }
            }
        }

        if (strtolower($node->nodeName) === 'a' && $node->getAttribute('target') === '_blank') {
            $node->setAttribute('rel', 'noopener noreferrer');
        }
    }

    /**
     * Buang properti CSS tata letak yang berbahaya dari hasil copy-paste eksternal
     * (float, position, width/height tetap pada blok teks) agar tidak merusak struktur halaman.
     */
    private static function sanitizeInlineStyle(string $style, string $tag): string
    {
        $blockedCommon = ['float', 'position', 'top', 'right', 'bottom', 'left', 'z-index'];
        $blockedBlocks = ['width', 'min-width', 'max-width', 'height', 'min-height', 'max-height', 'margin', 'margin-left', 'margin-right'];
        $isMediaOrTable = in_array($tag, ['img', 'table', 'td', 'th', 'col'], true);

        $kept = [];
        foreach (explode(';', $style) as $decl) {
            $decl = trim($decl);
            if ($decl === '' || ! str_contains($decl, ':')) {
                continue;
            }
            [$prop, $val] = array_map('trim', explode(':', $decl, 2));
            $propLower = strtolower($prop);
            if ($propLower === '' || $val === '') {
                continue;
            }
            if (in_array($propLower, $blockedCommon, true)) {
                continue;
            }
            if (! $isMediaOrTable && in_array($propLower, $blockedBlocks, true)) {
                continue;
            }
            $kept[] = $propLower.': '.$val;
        }

        return implode('; ', $kept);
    }

    private static function unwrap(DOMNode $node): void
    {
        $parent = $node->parentNode;

        if (! $parent) {
            return;
        }

        while ($node->firstChild) {
            $parent->insertBefore($node->firstChild, $node);
        }

        $parent->removeChild($node);
    }

    /**
     * <li> tanpa <ul>/<ol> induk tidak valid dan tampil sebagai teks mentah
     * di beberapa browser. Bungkus sekelompok <li>*yatim* menjadi <ul>/<ol>.
     */
    private static function wrapOrphanListItems(DOMElement $root): void
    {
        foreach (iterator_to_array($root->getElementsByTagName('li')) as $item) {
            if (! $item instanceof DOMElement) {
                continue;
            }

            $parent = $item->parentNode;

            if (! $parent instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($parent->nodeName);

            if ($tag === 'ul' || $tag === 'ol') {
                continue;
            }

            $document = $item->ownerDocument;

            if (! $document) {
                continue;
            }

            $wrapper = $document->createElement($tag === 'ol' ? 'ol' : 'ul');
            $siblings = [];

            $next = $item->nextSibling;

            while ($next instanceof DOMElement && strtolower($next->nodeName) === 'li') {
                $siblings[] = $next;
                $next = $next->nextSibling;
            }

            $item->parentNode?->insertBefore($wrapper, $item);
            $wrapper->appendChild($item);

            foreach ($siblings as $sibling) {
                $wrapper->appendChild($sibling);
            }
        }
    }
}
