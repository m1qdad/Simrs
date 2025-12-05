<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Penjamin;
use App\Models\Poliklinik;
use App\Models\Registrasi;
use carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class RawatJalanController extends Controller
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

        return view('rawat-jalan.index', $data);
    }

    public function create()
    {
        $data['poliklinik'] = Poliklinik::where('status', '1')->get();
        $data['dokter'] = Dokter::select('kd_dokter', 'nm_dokter')
        ->where('status', '1')->get();
        $data['penjamin'] = Penjamin::select('kd_pj', 'png_jawab')
        ->where('status', '1')->get();

        return view('rawat-jalan.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            //'no_antrian'    => 'required',
            'rekam_medis' => 'required',
            'poliklinik' => 'required',
            'dokter' => 'required',
            'penjamin' => 'required',
        ]);

        //cek status poli
        $cek_status_poli = Registrasi::where([
            ['kd_poli', '=', $request->poliklinik],
            ['no_rkm_medis', '=', $request->rekam_medis],
        ])
        ->count();

        if ($cek_status_poli > 0) {
            $status_poli = 'Lama';
        } else {
            $status_poli = 'Baru';
        }

        //cek biaya registrasi
        $biaya_reg = Poliklinik::where(
            'kd_poli',
            '=',
            $request->poliklinik
        )
        ->first();

        //cek status daftar
        $cek_status_daftar = Registrasi::where(
            'no_rkm_medis',
            '=',
            $request->rekam_medis
        )
        ->count();

        if ($cek_status_daftar > 0) {
            $status_daftar = 'Lama';
            $biaya_reg = $biaya_reg->registrasilama;
        } else {
            $status_daftar = 'Baru';
            $biaya_reg = $biaya_reg->registrasi;
        }

        //generate no rawat
        $max_no_rawat = Registrasi::where('tgl_registrasi', date('Y-m-d'))
        ->max('no_rawat');

        if ($max_no_rawat == null) {
            $no_rawat = date('Y/m/d') . '/000001';
        } else {
            $no_rawat = date('Y/m/d') . '/' . sprintf('%06s', 1 + substr($max_no_rawat, 11));
        }

        //generate no reg
        $max_no_reg = Registrasi::where([
            ['tgl_registrasi', '=', date('Y-m-d')],
            ['kd_poli', '=', $request->poliklinik],
            ['kd_dokter', '=', $request->dokter],
        ])->max('no_reg');

        if ($max_no_reg == null) {
            $no_reg = '001';
        } else {
            $no_reg = sprintf('%03s', ++$max_no_reg);
        }

        $umurdaftar = Carbon::parse($request->tanggal_lahir)->diff(Carbon::now())->format('%y');

        //insert to table reg_periksa
        $reg_periksa = Registrasi::insert([
            'no_reg' => $no_reg,
            'no_rawat' => $no_rawat,
            'tgl_registrasi' => date('Y-m-d'),
            'jam_reg' => date('H:i:s'),
            'kd_dokter' => $request->dokter,
            'no_rkm_medis' => $request->rekam_medis,
            'kd_poli' => $request->poliklinik,
            'p_jawab' => $request->penanggung_jawab,
            'almt_pj' => $request->alamat_pj,
            'hubunganpj' => $request->hubungan,
            'biaya_reg' => $biaya_reg,
            'stts' => 'Belum',
            'stts_daftar' => $status_daftar,
            'status_lanjut' => 'Ralan',
            'kd_pj' => $request->penjamin,
            'umurdaftar' => $umurdaftar,
            'sttsumur' => 'Th',
            'status_bayar' => 'Belum Bayar',
            'status_poli' => $status_poli,
        ]);

        return redirect()->route('rawat-jalan.index')->with('message', 'Sukses Menyimpan!');

    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['rawat_jalan'] = Registrasi::select(
            'no_reg',
            'no_rawat',
            'tgl_registrasi',
            'jam_reg',
            'reg_periksa.kd_dokter',
            'reg_periksa.no_rkm_medis',
            'reg_periksa.kd_poli',
            'p_jawab',
            'stts',
            'reg_periksa.kd_pj',
            'umurdaftar',
            'status_bayar',
            'pasien.nm_pasien',
            'poliklinik.nm_poli',
            'dokter.nm_dokter'
        )
        ->join('pasien', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
        ->join('dokter', 'dokter.kd_dokter', '=', 'reg_periksa.kd_dokter')
        ->join('poliklinik', 'poliklinik.kd_poli', '=', 'reg_periksa.kd_poli')
        ->join('penjab', 'penjab.kd_pj', '=', 'reg_periksa.kd_pj')
        ->where('no_rawat', Crypt::decryptString($id))->first();

        $data['poliklinik'] = Poliklinik::where('status', '1')->get();
        $data['dokter'] = Dokter::select('kd_dokter', 'nm_dokter')
        ->where('status', '1')->get();
        $data['penjamin'] = Penjamin::select('kd_pj', 'png_jawab')
        ->where('status', '1')->get();

        return view('rawat-jalan.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'rekam_medis' => 'required',
            'poliklinik' => 'required',
            'dokter' => 'required',
            'penjamin' => 'required',
        ]);

        Registrasi::where('no_rawat', Crypt::decryptString($id))
        ->update([
            'kd_poli' => $request->poliklinik,
            'kd_dokter' => $request->dokter,
            'kd_pj' => $request->penjamin,
        ]);

        return redirect()->route('rawat-jalan.index')->with('message', 'Sukses Update Data !');
    }

    public function destroy(string $id)
    {
        try {

            Registrasi::where('no_rawat', Crypt::decryptString($id))->delete();

            return redirect()->route('rawat-jalan.index')->with('message', 'Sukses Menghapus Data !');

        } catch (\Illuminate\Database\QueryException $ex) {

            return redirect()->route('rawat-jalan.index')->with('message', 'Error! Data Pasien Sudah Ada Yang Di Input !');

        }
    }
}
