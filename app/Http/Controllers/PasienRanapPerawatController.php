<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use Illuminate\Http\Request;

class PasienRanapPerawatController extends Controller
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

        $data['rawat_inap'] = Registrasi::select(
            'kamar_inap.tgl_masuk',
            'kamar_inap.jam_masuk',
            'kamar_inap.tgl_keluar',
            'kamar_inap.jam_keluar',
            'kamar_inap.no_rawat',
            'kamar.kelas',
            'bangsal.nm_bangsal',
            'reg_periksa.no_rkm_medis',
            'pasien.nm_pasien'
        )
        ->join('kamar_inap', 'kamar_inap.no_rawat', '=', 'reg_periksa.no_rawat')
        ->join('kamar', 'kamar.kd_kamar', '=', 'kamar_inap.kd_kamar')
        ->join('bangsal', 'bangsal.kd_bangsal', '=', 'kamar.kd_bangsal')
        ->join('pasien', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
        ->join('penjab', 'penjab.kd_pj', '=', 'reg_periksa.kd_pj')
        ->when($search, function ($query) use ($search) {
            return $query->where('pasien.nm_pasien', 'LIKE', "%{$search}%")
            ->orWhere('reg_periksa.no_rkm_medis', $search)
            ->orWhere('pasien.no_ktp', $search);
        })
        ->where('reg_periksa.status_lanjut', 'Ranap')
        ->orderBy('kamar_inap.no_rawat', 'DESC')
        ->paginate($number_paginate);

        $data['search'] = $search;
        $data['select'] = $select;

        return view('rawat-inap-perawat.index', $data);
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
