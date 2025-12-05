<?php

namespace App\Http\Controllers;

use App\Models\PemeriksaanRalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PemeriksaanRalanController extends Controller
{
    public function index(Request $request)
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        PemeriksaanRalan::insert(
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
                'lingkar_perut' => $request->lp,
                'rtl' => $request->plan,
                'penilaian' => $request->asesmen,
                'instruksi' => $request->instruksi,
                'evaluasi' => $request->evaluasi,
                'nip' => session('user')->nik,
            ]
        );

        return redirect()->route('pasien-ralan.show', Crypt::encryptString($request->no_rawat))
        ->with('message', 'Sukses Menyimpan!');
    }

    public function show(string $id)
    {
        $data['pemeriksaan_ralan'] = PemeriksaanRalan::join('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ralan.nip')
        ->where('no_rawat', Crypt::encryptString($id))
        ->get();

        return view('pemeriksaan_ralan.index', $data);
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

        $hapus = PemeriksaanRalan::where('no_rawat', Crypt::decryptString($id))
        ->where('tgl_perawatan', $request->tgl_perawatan)
        ->where('jam_rawat', $request->jam_rawat)
        ->where('nip', session('user')->nik)
        ->delete();

        if ($hapus) {

            return redirect()->route('pasien-ralan.show', $id)
            ->with('message', 'Sukses Menghapus Data !');

        } else {

            return redirect()->route('pasien-ralan.show', $id)
            ->with('message', 'Gagal Menghapus Data !');

        }

    }
}
