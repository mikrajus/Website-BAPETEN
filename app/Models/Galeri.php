<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri';

    public $timestamps = false;

    protected $guarded = [];

    public function files()
    {
        return $this->hasMany(GaleriFile::class, 'galeri_id')->orderBy('order')->orderBy('id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFirstImageUrlAttribute()
    {
        foreach ($this->files as $file) {
            if (MediaUrl::isImage($file->file)) {
                return MediaUrl::src($file->file, 'galeri');
            }
        }

        return null;
    }
}
