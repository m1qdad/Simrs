<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataBarang extends Model
{
    protected $table = 'databarang';
    protected $primaryKey = 'kode_brng';
    protected $fillable = [
        'kode_brng', 
        'nama_brng', 
        'kode_satbesar', 
        'kode_sat',
        'letak_barang', 
        'dasar', 
        'h_beli',
        'ralan', 
        'kelas1', 
        'kelas2',
        'kelas3', 
        'utama', 
        'vip',
        'vvip', 
        'beliluar', 
        'jualbebas',
        'stokminimal',
        'kdjns',
        'isi',
        'expire',
        'status',
        'kode_industri',
        'kode_kategori',
        'kode_golongan'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
