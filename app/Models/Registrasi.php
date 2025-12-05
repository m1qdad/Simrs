<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Registrasi extends Model
{
    protected $table = 'reg_periksa';
    protected $primaryKey = 'no_rawat';
    protected $fillable = [];
    public $incrementing = false;
    public $timestamps = false;

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'no_rkm_medis', 'no_rkm_medis');
    }

    public function getUmurLengkapAttribute()
    {

        if (!isset($this->attributes['tgl_lahir']) || !isset($this->attributes['tgl_registrasi'])) {
            return 'Data Tgl Tidak Lengkap';
        }

        try {
            $tanggalLahir = Carbon::parse($this->attributes['tgl_lahir']);
            $tanggalPendaftaran = Carbon::parse($this->attributes['tgl_registrasi']);
        } catch (\Exception $e) {
            return 'Format Tanggal Salah';
        }

        $diff = $tanggalLahir->diff($tanggalPendaftaran);

        return "{$diff->y} Thn, {$diff->m} Bln, {$diff->d} Hari";
    }

}
