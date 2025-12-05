<?php

namespace App\Http\Controllers;

use App\Models\PemeriksaanRanap;
use App\Models\Registrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PemeriksaanRanapController extends Controller
{
    public function index(Request $request)
    {
        //
    }

    public function create(Request $request)
    {
        return view('pemeriksaan_ranap.create');
    }

    public function store(Request $request)
    {
        PemeriksaanRanap::insert(
            [
                'no_rawat' => $request->no_rawat,
                'tgl_perawatan' => date('Y-m-d'),
                'jam_rawat' => date('H:i:s'),
                'suhu_tubuh' => $request->suhu,
                'tensi' => $request->tensi,
                'nadi' => $request->nadi,
                'respirasi' => $request->respirasi,
                'tinggi' => $request->tinggi,
                'berat' => $request->berat,
                'spo2' => $request->spo2,
                'gcs' => $request->gcs,
                'kesadaran' => $request->kesadaran,
                'keluhan' => $request->subject,
                'pemeriksaan' => $request->object,
                'alergi' => $request->alergi,
                'rtl' => $request->plan,
                'penilaian' => $request->asesmen,
                'instruksi' => $request->instruksi,
                'evaluasi' => $request->evaluasi,
                'nip' => Session('userData')->nik,
            ]
        );

        return redirect('pemeriksaan_ranap/' . Crypt::encryptString($request->no_rawat))->with('message', 'Sukses Menyimpan!');
    }

    public function show(string $id)
    {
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
        ->join('dokter', 'dokter.kd_dokter', '=', 'reg_periksa.kd_dokter')
        ->join('poliklinik', 'poliklinik.kd_poli', '=', 'reg_periksa.kd_poli')
        ->where(['reg_periksa.no_rawat' => Crypt::decryptString($id), 'status_lanjut' => 'Ranap'])
        ->first();

        $data['pemeriksaan_ranap'] = PemeriksaanRanap::join('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ranap.nip')
        ->where('no_rawat', Crypt::decryptString($id))
        ->get();

        $data['get_pemeriksaan'] = PemeriksaanRanap::join('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ranap.nip')
        ->where('no_rawat', Crypt::decryptString($id))
        ->first();

        return view('pemeriksaan_ranap.show', $data);
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(Request $request, string $id)
    {
        if (Session('userData')->nik == $request->nip) {

            $no_rawat = Crypt::decryptString($id);

            PemeriksaanRanap::where([
                'no_rawat' => $no_rawat,
                'jam_rawat' => $request->jam,
                'nip' => $request->nip,
            ])->delete();

            return redirect('pemeriksaan_ranap/' . $id)->with(['message' => 'Sukses Menghapus Pemeriksaan']);

        } else {

            return redirect('pemeriksaan_ranap/' . $id)->with(['message' => 'No Access..., Yang dapat menghapus SOAP ini hanya user pembuat!']);

        }
    }
}
