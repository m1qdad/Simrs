<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';
    protected $primaryKey = 'kd_jbtn';
    protected $fillable = [];
    public $incrementing = false;
    public $timestamps = false;
}
