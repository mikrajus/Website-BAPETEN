<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostKategori extends Model
{
    /** Kategori penampung untuk berita yang kategorinya dihapus. */
    public const PENAMPUNG = 'Tak Berkategori';

    protected $table = 'post_kategori';

    public $timestamps = false;

    protected $guarded = [];

    public function getDisplayNameAttribute(): string
    {
        if (app()->getLocale() === 'en') {
            $en = trim((string) ($this->attributes['nama_kategori_en'] ?? ''));
            if ($en !== '') {
                return $en;
            }
        }

        return (string) ($this->attributes['nama_kategori'] ?? '');
    }

    /** Ambil kategori penampung; buat otomatis bila belum ada. */
    public static function penampung(): self
    {
        return static::firstOrCreate(
            ['nama_kategori' => self::PENAMPUNG],
            ['is_active' => '1'],
        );
    }
}
