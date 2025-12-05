<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBarang extends Model
{
    protected $table = 'kategori_barang';
    protected $primaryKey = 'kode';
    protected $fillable = [
        'kode',
        'nama',
    ];
    public $incrementing = false;
    public $timestamps = false;
}
