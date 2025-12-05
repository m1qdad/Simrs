<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RujukanInternalPoli extends Model
{
    protected $table = 'rujukan_internal_poli';
    protected $primaryKey = 'no_rawat';
    protected $fillable = [];
    public $incrementing = false;
    public $timestamps = false;
}
