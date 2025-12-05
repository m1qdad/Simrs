<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Industrifarmasi extends Model
{
    protected $table = 'industrifarmasi';
    protected $primaryKey = 'kode_industri';
    protected $fillable = [
        'kode_industri',
        'nama_industri',
        'alamat',
        'kota',
        'no_telp',
    ];
    public $incrementing = false;
    public $timestamps = false;
}
