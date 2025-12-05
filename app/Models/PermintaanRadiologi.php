<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanRadiologi extends Model
{
    protected $table = 'permintaan_radiologi';
    protected $primaryKey = 'noorder';
    protected $fillable = [];
    public $incrementing = false;
    public $timestamps = false;
}
