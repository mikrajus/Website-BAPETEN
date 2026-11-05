<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengawasan extends Model
{
    protected $table = 'pengawasan';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];
}
