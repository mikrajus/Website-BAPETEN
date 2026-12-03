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

    public function localizedTitle(?string $locale = null): string
    {
        $lang = $locale ?? app()->getLocale();
        if ($lang === 'en') {
            return trim((string) ($this->attributes['title_en'] ?? ''));
        }

        return (string) ($this->attributes['title'] ?? '');
    }

    public function localizedDescription(?string $locale = null): string
    {
        $lang = $locale ?? app()->getLocale();
        if ($lang === 'en') {
            return trim((string) ($this->attributes['description_en'] ?? ''));
        }

        return (string) ($this->attributes['description'] ?? '');
    }

    public function getShortTitleAttribute(): string
    {
        return \Illuminate\Support\Str::limit($this->localizedTitle(), 70);
    }

    public function getShortDescriptionAttribute(): string
    {
        $raw = trim(strip_tags($this->localizedDescription()));

        return $raw !== '' ? \Illuminate\Support\Str::limit($raw, 170) : '';
    }

    public function getVideoEmbedUrlAttribute(): ?string
    {
        if ((string) $this->type !== '1') {
            return null;
        }

        $videoUrl = trim((string) ($this->attributes['video_url'] ?? ''));
        if ($videoUrl === '') {
            return null;
        }

        $ytId = \App\Support\Html::youtubeId($videoUrl);
        if ($ytId !== null) {
            return 'https://www.youtube.com/embed/'.$ytId.'?rel=0';
        }

        if (str_starts_with($videoUrl, 'https://') || str_starts_with($videoUrl, 'http://')) {
            return $videoUrl;
        }

        return null;
    }

    public function getTargetUrlAttribute(): string
    {
        $raw = trim((string) ($this->attributes['url'] ?? ''));
        if ($raw === '' || $raw === '#') {
            return route('public.publikasi');
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, '/')) {
            return $raw;
        }

        if (preg_match('/^[a-z0-9.-]+\.[a-z]{2,}(?:\/.*)?$/i', $raw)) {
            return 'https://'.$raw;
        }

        return url('/'.ltrim($raw, '/'));
    }
}
