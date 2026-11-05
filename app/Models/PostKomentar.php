<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostKomentar extends Model
{
    protected $table = 'post_komentar';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
