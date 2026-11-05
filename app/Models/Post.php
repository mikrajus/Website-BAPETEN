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
}
