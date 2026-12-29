<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'post';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];

    /** Pilihan bahasa (kolom enum `bahasa`) */
    public const BAHASA = [
        '1' => 'Bahasa Indonesia',
        '2' => 'Inggris',
    ];

    /** Label ringkas bahasa untuk daftar/tabel */
    public const BAHASA_SINGKAT = [
        '1' => 'Indonesia',
        '2' => 'Inggris',
    ];

    /** Pilihan jenis server (kolom enum `jenis_server`) */
    public const JENIS_SERVER = [
        '1' => 'Internet',
        '2' => 'Internet + Intranet',
        '3' => 'Intranet',
    ];

    /** Batas maksimal unggahan gambar pada kolom `image_news` */
    public const MAX_IMAGE_NEWS = 6;

    /** Pilihan status komentar (kolom enum `status_komentar`) */
    public const STATUS_KOMENTAR = [
        '0' => 'Tidak Aktif',
        '1' => 'Aktif',
    ];

    // Teks abstrak bersih dari tag HTML (untuk tampilan ringkasan)
    public function getAbstrakTextAttribute()
    {
        $text = trim(strip_tags($this->attributes['abstrak'] ?? ''));

        return html_entity_decode($text);
    }

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(PostKategori::class, 'kategori_id'); // Sesuaikan nama kolom foreign key-nya
    }

    public function status()
    {
        return $this->belongsTo(PostStatus::class, 'status_id');
    }

    public function tipe()
    {
        return $this->belongsTo(PostTipe::class, 'tipe_id');
    }

    public function galeri()
    {
        return $this->belongsTo(Galeri::class, 'galeri_id');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

    public function komentars()
    {
        return $this->hasMany(PostKomentar::class, 'post_id');
    }

    public function penulis()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getThumbnailUrlAttribute()
    {
        return MediaUrl::src($this->thumbnail, 'thumb');
    }

    /**
     * Daftar path gambar berita (mendukung format lama 1 string maupun array JSON hingga 6 gambar).
     *
     * @return list<string>
     */
    public function getImageNewsListAttribute(): array
    {
        $raw = $this->attributes['image_news'] ?? null;
        if (! is_string($raw)) {
            return [];
        }

        $trimmed = trim($raw);
        if ($trimmed === '') {
            return [];
        }

        if (str_starts_with($trimmed, '[')) {
            $decoded = json_decode($trimmed, true);
            if (is_array($decoded)) {
                return array_slice(
                    array_values(array_filter(
                        array_map(static fn ($item) => is_string($item) ? trim($item) : '', $decoded),
                        static fn (string $path) => $path !== ''
                    )),
                    0,
                    self::MAX_IMAGE_NEWS
                );
            }
        }

        return [$trimmed];
    }

    /**
     * Daftar URL lengkap gambar berita yang siap dirender di halaman publik/admin.
     *
     * @return list<string>
     */
    public function getImageNewsUrlsAttribute(): array
    {
        return array_values(array_filter(
            array_map(
                static fn (string $path) => MediaUrl::src($path, 'image-news'),
                $this->image_news_list
            ),
            static fn (?string $url) => is_string($url) && $url !== ''
        ));
    }

    /**
     * Format penyimpanan kolom `image_news`: 1 gambar tetap disimpan sebagai string biasa (kompatibel legacy),
     * sedangkan 2–6 gambar disimpan sebagai JSON array.
     *
     * @param  array<int, string>  $paths
     */
    public static function encodeImageNews(array $paths): ?string
    {
        $clean = array_slice(
            array_values(array_filter(
                array_map(static fn ($path) => is_string($path) ? trim($path) : '', $paths),
                static fn (string $path) => $path !== ''
            )),
            0,
            self::MAX_IMAGE_NEWS
        );

        if ($clean === []) {
            return null;
        }

        if (count($clean) === 1) {
            return $clean[0];
        }

        return json_encode($clean, JSON_UNESCAPED_SLASHES);
    }

    public function getImageNewsUrlAttribute()
    {
        $first = $this->image_news_list[0] ?? null;

        return MediaUrl::src($first, 'image-news');
    }

    public function getDetailUrlAttribute(): string
    {
        return route('public.berita.detail', $this->url ?: $this->id);
    }

    public function localizedJudul(?string $locale = null): string
    {
        $lang = $locale ?? app()->getLocale();
        if ($lang === 'en') {
            $en = trim((string) ($this->attributes['judul_en'] ?? ''));
            if ($en !== '') {
                return $en;
            }

            if ((string) ($this->attributes['bahasa'] ?? '') === '2') {
                return (string) ($this->attributes['judul'] ?? '');
            }

            return '';
        }

        return (string) ($this->attributes['judul'] ?? '');
    }

    public function localizedAbstrak(?string $locale = null): string
    {
        $lang = $locale ?? app()->getLocale();
        if ($lang === 'en') {
            $en = trim((string) ($this->attributes['abstrak_en'] ?? ''));
            if ($en !== '') {
                return $en;
            }

            if ((string) ($this->attributes['bahasa'] ?? '') === '2') {
                return (string) ($this->attributes['abstrak'] ?? '');
            }

            return '';
        }

        return (string) ($this->attributes['abstrak'] ?? '');
    }

    public function localizedKonten(?string $locale = null): string
    {
        $lang = $locale ?? app()->getLocale();
        if ($lang === 'en') {
            $en = trim((string) ($this->attributes['konten_en'] ?? ''));
            if ($en !== '') {
                return $en;
            }

            if ((string) ($this->attributes['bahasa'] ?? '') === '2') {
                return (string) ($this->attributes['konten'] ?? '');
            }

            return '';
        }

        return (string) ($this->attributes['konten'] ?? '');
    }

    public function hasEnglishContent(): bool
    {
        return trim((string) ($this->attributes['judul_en'] ?? '')) !== ''
            || trim((string) ($this->attributes['konten_en'] ?? '')) !== ''
            || trim((string) ($this->attributes['abstrak_en'] ?? '')) !== ''
            || (string) ($this->attributes['bahasa'] ?? '') === '2';
    }

    public function getDisplayJudulAttribute(): string
    {
        return $this->localizedJudul();
    }

    public function getDisplayAbstrakAttribute(): string
    {
        return $this->localizedAbstrak();
    }

    public function getDisplayKontenAttribute(): string
    {
        return $this->localizedKonten();
    }

    public function getFormattedDateAttribute(): string
    {
        $raw = $this->tgl_tayang ?: $this->created_at;
        if (! $raw) {
            return '';
        }

        return \Carbon\Carbon::parse($raw)->locale(app()->getLocale())->translatedFormat('d F Y');
    }

    public function getShortDateAttribute(): string
    {
        $raw = $this->tgl_tayang ?: $this->created_at;
        if (! $raw) {
            return '';
        }

        return \Carbon\Carbon::parse($raw)->locale(app()->getLocale())->translatedFormat('d M Y');
    }

    public function getExcerptAttribute(): string
    {
        $raw = $this->localizedAbstrak() ?: $this->localizedKonten();

        return \Illuminate\Support\Str::limit(trim(strip_tags($raw)), 210);
    }

    public function getShortTitleAttribute(): string
    {
        return \Illuminate\Support\Str::limit($this->localizedJudul(), 75);
    }

    public function getFormattedViewsAttribute(): string
    {
        return number_format((int) ($this->lihat ?? 0));
    }
}
