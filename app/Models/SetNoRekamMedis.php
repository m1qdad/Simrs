<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SetNoRekamMedis extends Model
{
    protected $table = 'set_no_rkm_medis';
    protected $primaryKey = 'no_rkm_medis';
    protected $fillable = [
        'no_rkm_medis'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
