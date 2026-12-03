<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];

    public function localizedName(?string $locale = null): string
    {
        $lang = $locale ?? app()->getLocale();
        if ($lang === 'en') {
            $en = trim(strip_tags((string) ($this->attributes['english_name'] ?? '')));
            if ($en !== '') {
                return $en;
            }
        }

        return trim(strip_tags((string) ($this->attributes['name'] ?? '')));
    }

    public function localizedContent(?string $locale = null): string
    {
        $lang = $locale ?? app()->getLocale();
        if ($lang === 'en') {
            return trim((string) ($this->attributes['content_en'] ?? ''));
        }

        return (string) ($this->attributes['content'] ?? '');
    }

    public function parentMenu()
    {
        return $this->belongsTo(self::class, 'parent', 'id');
    }
}
