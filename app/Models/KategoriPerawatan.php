<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPerawatan extends Model
{
    protected $table = 'kategori_perawatan';
    protected $primaryKey = 'kd_kategori';
    protected $fillable = [
        'kd_kategori', 
        'nm_kategori'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
