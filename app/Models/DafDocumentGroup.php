<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DafDocumentGroup extends Model
{
    protected $table = 'daf_document_group';

    public $timestamps = false;

    protected $guarded = [];

    public function pengelola()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
