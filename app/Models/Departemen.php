<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $table = 'departemen';
    protected $primaryKey = 'dep_id';
    protected $fillable = [];
    public $incrementing = false;
    public $timestamps = false;
}
