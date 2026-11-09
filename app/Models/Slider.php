<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $table = 'slider';

    public $timestamps = false;

    protected $guarded = [];

    public function getThumbUrlAttribute()
    {
        if ((string) $this->type === '1' || ! MediaUrl::isImage($this->file)) {
            return null;
        }

        return MediaUrl::src($this->file, 'slider');
    }

    public function getShortTitleAttribute(): string
    {
        return \Illuminate\Support\Str::limit((string) $this->title, 70);
    }

    public function getShortDescriptionAttribute(): string
    {
        $fallback = session('public_locale') === 'en'
            ? 'Official nuclear regulatory supervision information from BAPETEN.'
            : 'Informasi resmi pengawasan ketenaganukliran Badan Pengawas Tenaga Nuklir.';

        $raw = $this->description ?: $fallback;

        return \Illuminate\Support\Str::limit(trim(strip_tags((string) $raw)), 170);
    }

    public function getTargetUrlAttribute(): string
    {
        return $this->url ?: route('public.publikasi');
    }
}
