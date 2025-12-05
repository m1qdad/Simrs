<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $table = 'bank';
    protected $primaryKey = null;
    protected $fillable = [];
    public $incrementing = false;
    public $timestamps = false;
}
