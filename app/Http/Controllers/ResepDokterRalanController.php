<?php

namespace App\Http\Controllers;

use App\Models\PemeriksaanRalan;
use App\Models\Registrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class ResepDokterRalanController extends Controller
{
    public function index(Request $request)
    {
        //
    }

    public function create(string $id)
    {
        $data['no_rawat'] = Crypt::decryptString($id);

        $data['registrasi'] = Registrasi::select(
            'reg_periksa.tgl_registrasi',
            'reg_periksa.no_reg',
            'reg_periksa.no_rawat',
            'reg_periksa.no_rkm_medis',
            'reg_periksa.stts',
            'reg_periksa.status_lanjut',
            'pasien.nip',
            'pasien.nm_pasien',
            'pasien.tgl_lahir',
            'penjab.png_jawab'
        )
        ->join('pasien', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
        ->join('penjab', 'penjab.kd_pj', '=', 'reg_periksa.kd_pj')
        ->where('reg_periksa.no_rawat', $data['no_rawat'])
        ->first();

        $data['pemeriksaan'] = PemeriksaanRalan::join('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ralan.nip')
        ->where('no_rawat', $data['no_rawat'])
        ->get();

        return view('resep_dokter_ralan.create', $data);
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
