<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencyIndex extends Model
{
    protected $table = 'emergency_index';
    protected $primaryKey = 'kode_emergency';
    protected $fillable = [
        'kode_emergency', 
        'nama_emergency', 
        'indek'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
