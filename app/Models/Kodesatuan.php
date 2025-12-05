<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kodesatuan extends Model
{
    protected $table = 'kodesatuan';
    protected $primaryKey = 'kode_sat';
    protected $fillable = [
        'kode_sat',
        'satuan',
    ];
    public $incrementing = false;
    public $timestamps = false;
}
