<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $table = 'video';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];
}
