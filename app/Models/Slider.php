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
}
