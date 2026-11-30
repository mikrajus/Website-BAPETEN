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

    public function getImageNewsUrlAttribute()
    {
        return MediaUrl::src($this->image_news, 'image-news');
    }

    public function getDetailUrlAttribute(): string
    {
        return route('public.berita.detail', $this->url ?: $this->id);
    }

    public function getFormattedDateAttribute(): string
    {
        $raw = $this->tgl_tayang ?: $this->created_at;
        if (! $raw) {
            return '';
        }

        return \Carbon\Carbon::parse($raw)->translatedFormat('d F Y');
    }

    public function getShortDateAttribute(): string
    {
        $raw = $this->tgl_tayang ?: $this->created_at;
        if (! $raw) {
            return '';
        }

        return \Carbon\Carbon::parse($raw)->translatedFormat('d M Y');
    }

    public function getExcerptAttribute(): string
    {
        $raw = $this->abstrak ?: $this->konten ?: '';

        return \Illuminate\Support\Str::limit(trim(strip_tags((string) $raw)), 210);
    }

    public function getShortTitleAttribute(): string
    {
        return \Illuminate\Support\Str::limit((string) $this->judul, 75);
    }

    public function getFormattedViewsAttribute(): string
    {
        return number_format((int) ($this->lihat ?? 0));
    }
}
