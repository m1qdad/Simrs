<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenisbarang extends Model
{
    protected $table = 'jenis';
    protected $primaryKey = 'kdjns';
    protected $fillable = [
        'kdjns',
        'nama',
        'keterangan',
    ];
    public $incrementing = false;
    public $timestamps = false;
}
