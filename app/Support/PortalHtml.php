<?php

namespace App\Support;

use DOMDocument;
use DOMElement;

/**
 * Utilitas bersama untuk normalisasi, sanitasi, dan ekstraksi struktur HTML portal publik.
 */
final class PortalHtml
{
    /**
     * Menormalisasi URL media lokal/legacy dan membersihkan HTML agar aman dirender dengan {!! !!}.
     */
    public static function normalizeContentHtml(?string $html): string
    {
        if ($html === null || trim($html) === '') {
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
            static function (array $m) use ($legacyBase): string {
                $localPath = public_path(ltrim($m[2], '/'));
                if (is_file($localPath)) {
                    return $m[1] . $m[2] . $m[3];
                }

                return $m[1] . $legacyBase . $m[2] . $m[3];
            },
            $normalized
        ) ?? $normalized;

        return Html::clean($normalized);
    }

    /**
     * Mengubah HTML menjadi teks polos bersih (entity didekode, spasi dirapatkan).
     */
    public static function plainText(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $decoded = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $decoded = preg_replace('/\x{00A0}/u', ' ', $decoded) ?? $decoded;
        $normalized = preg_replace('/\s+/u', ' ', $decoded) ?? $decoded;

        return trim($normalized);
    }

    /**
     * Mengekstrak dan menghapus paragraf catatan "Sumber:" / "Source:" dari HTML.
     *
     * @return array{html: string, source: string}
     */
    public static function extractSourceNote(string $html): array
    {
        $source = '';
        if (preg_match('/<p[^>]*>\s*(?:<em>)?\s*(?:Source|Sumber)\s*:\s*(.*?)(?:<\/em>)?\s*<\/p>/isu', $html, $sm)) {
            $source = self::plainText($sm[1]);
        }

        $cleaned = preg_replace('/<p[^>]*>\s*(?:<em>)?\s*(?:Source|Sumber)\s*:.*?<\/p>/isu', '', $html) ?? $html;

        return [
            'html' => $cleaned,
            'source' => $source,
        ];
    }

    /**
     * Mendeteksi level tag heading utama & subheading yang digunakan pada konten HTML.
     *
     * @return array{main: ?string, sub: ?string, counts: array{h1: int, h2: int, h3: int, h4: int}}
     */
    public static function detectHeadingHierarchy(string $html): array
    {
        $counts = [
            'h1' => (int) preg_match_all('/<h1\b[^>]*>.*?<\/h1>/isu', $html),
            'h2' => (int) preg_match_all('/<h2\b[^>]*>.*?<\/h2>/isu', $html),
            'h3' => (int) preg_match_all('/<h3\b[^>]*>.*?<\/h3>/isu', $html),
            'h4' => (int) preg_match_all('/<h4\b[^>]*>.*?<\/h4>/isu', $html),
        ];

        $main = null;
        $sub = null;

        if ($counts['h1'] >= 1) {
            $main = 'h1';
            $sub = 'h[234]';
        } elseif ($counts['h2'] >= 1) {
            $main = 'h2';
            $sub = 'h[34]';
        } elseif ($counts['h3'] >= 1) {
            $main = 'h3';
            $sub = 'h4';
        } elseif ($counts['h4'] >= 1) {
            $main = 'h4';
            $sub = null;
        }

        return [
            'main' => $main,
            'sub' => $sub,
            'counts' => $counts,
        ];
    }

    /**
     * Mengekstrak daftar paragraf teks bersih (mengabaikan tag <img>).
     *
     * @return list<string>
     */
    public static function extractParagraphs(string $html): array
    {
        $paragraphs = [];
        if (preg_match_all('/<p\b[^>]*>(.*?)<\/p>/isu', $html, $pMatches)) {
            foreach ($pMatches[1] as $pInner) {
                $trimmed = trim(preg_replace('/<img[^>]*>/i', '', $pInner) ?? $pInner);
                $text = self::plainText($trimmed);
                if ($text !== '') {
                    $paragraphs[] = $text;
                }
            }
        } else {
            $trimmed = trim(preg_replace('/<img[^>]*>/i', '', $html) ?? $html);
            $text = self::plainText($trimmed);
            if ($text !== '') {
                $paragraphs[] = $text;
            }
        }

        return $paragraphs;
    }

    /**
     * Mengambil URL gambar pertama yang aman (relatif `/` atau `http(s)://`) dari HTML.
     */
    public static function extractFirstSafeImageUrl(string $html): string
    {
        if (! preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $imgMatch)) {
            return '';
        }

        $decoded = trim(html_entity_decode($imgMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($decoded === '') {
            return '';
        }

        if (str_starts_with($decoded, '/') && ! str_starts_with($decoded, '//')) {
            return $decoded;
        }

        if (str_starts_with($decoded, 'http://') || str_starts_with($decoded, 'https://')) {
            return $decoded;
        }

        return '';
    }

    /**
     * Memuat potongan HTML ke dalam DOMDocument yang dibungkus elemen root aman.
     *
     * @return ?array{dom: DOMDocument, root: DOMElement}
     */
    public static function loadDomRoot(string $html): ?array
    {
        if (trim($html) === '') {
            return null;
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $loaded = $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="__portal_root__">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        if (! $loaded) {
            return null;
        }

        $root = $dom->getElementById('__portal_root__') ?? $dom->documentElement;
        if (! $root instanceof DOMElement) {
            return null;
        }

        return ['dom' => $dom, 'root' => $root];
    }

    public static function innerHtml(DOMElement $element, DOMDocument $dom): string
    {
        $html = '';
        foreach ($element->childNodes as $child) {
            $html .= $dom->saveHTML($child);
        }

        return $html;
    }

    /**
     * Menyaring HTML menjadi hanya tag inline aman tanpa inline style/class.
     */
    public static function sanitizeInlineHtml(string $html): string
    {
        $cleaned = Html::clean($html);
        $stripped = strip_tags($cleaned, '<strong><b><em><i><u><a><br><sup><sub>');
        $stripped = preg_replace('/\s+style="[^"]*"/i', '', $stripped) ?? $stripped;
        $stripped = preg_replace('/\s+class="[^"]*"/i', '', $stripped) ?? $stripped;

        return trim($stripped);
    }

    /**
     * Memotong teks pada batas kata utuh.
     */
    public static function trimByWord(string $text, int $maxLength): string
    {
        if ($maxLength <= 0 || mb_strlen($text) <= $maxLength) {
            return $text;
        }

        $cut = mb_substr($text, 0, $maxLength);
        $lastSpace = mb_strrpos($cut, ' ');
        if ($lastSpace !== false && $lastSpace > (int) ($maxLength * 0.6)) {
            $cut = mb_substr($cut, 0, $lastSpace);
        }

        return rtrim($cut, " \t\n\r\0\x0B,;:-") . '...';
    }
}
