<?php

namespace App\Http\Controllers;

use App\Models\PemeriksaanRalan;
use App\Models\RawatJalanPerawat;
use App\Models\Registrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PasienRalanPerawatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $select = $request->select;

        if (empty($search)) {
            $number_paginate = 10;
        } else {
            $number_paginate = 100;
        }

        $data['data'] = Registrasi::select(
            'tgl_registrasi',
            'jam_reg',
            'no_rawat',
            'reg_periksa.no_rkm_medis',
            'pasien.nm_pasien',
            'pasien.tgl_lahir',
            'poliklinik.nm_poli',
            'dokter.nm_dokter',
            'no_reg',
            'stts',
            'status_bayar',
            'png_jawab'
        )
        ->join('pasien', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
        ->join('dokter', 'dokter.kd_dokter', '=', 'reg_periksa.kd_dokter')
        ->join('poliklinik', 'poliklinik.kd_poli', '=', 'reg_periksa.kd_poli')
        ->join('penjab', 'penjab.kd_pj', '=', 'reg_periksa.kd_pj')
        ->when($search, function ($query) use ($search) {
            return $query->where('pasien.tgl_lahir', 'LIKE', "%{$search}%")
            ->orWhere('nm_pasien', 'LIKE', "%{$search}%")
            ->orWhere('reg_periksa.no_rkm_medis', $search)
            ->orWhere('no_ktp', $search);
        })
        ->where('reg_periksa.status_lanjut', 'Ralan')
        ->orderBy('no_rawat', 'DESC')
        ->paginate($number_paginate);

        $data['search'] = $search;
        $data['select'] = $select;

        return view('pasien-ralan-perawat.index', $data);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //

    }

    public function show(string $id)
    {
        $id = Crypt::decryptString($id);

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
            'penjab.png_jawab',
            'poliklinik.nm_poli',
            'dokter.nm_dokter',
        )
        ->join('pasien', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
        ->join('penjab', 'penjab.kd_pj', '=', 'reg_periksa.kd_pj')
        ->join('poliklinik', 'poliklinik.kd_poli', '=', 'reg_periksa.kd_poli')
        ->join('dokter', 'dokter.kd_dokter', '=', 'reg_periksa.kd_dokter')
        ->where([
            'reg_periksa.no_rawat' => $id,
            'status_lanjut' => 'Ralan',
        ])
        ->first();

        $data['pemeriksaan'] = PemeriksaanRalan::join('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ralan.nip')
        ->where('no_rawat', $id)
        ->get();

        $data['get_pemeriksaan'] = PemeriksaanRalan::join('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ralan.nip')
        ->where('no_rawat', $id)
        ->first();

        $data['perawatan'] = RawatJalanPerawat::join('jns_perawatan', 'jns_perawatan.kd_jenis_prw', '=', 'rawat_jl_pr.kd_jenis_prw')
        ->join('petugas', 'petugas.nip', '=', 'rawat_jl_pr.nip')
        ->where('no_rawat', $id)
        ->get();

        return view('pasien-ralan-perawat.show', $data);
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
