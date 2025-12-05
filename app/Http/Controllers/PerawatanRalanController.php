<?php

namespace App\Http\Controllers;

use App\Models\RawatJalanDokter;
use App\Models\Registrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PerawatanRalanController extends Controller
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
        $request->validate(['no_rawat' => 'required', 'kode' => 'required']);

        $cekPembayaran = Registrasi::where('no_rawat', $request->no_rawat)
        ->first();

        if ($cekPembayaran->status_bayar == 'Sudah Bayar') {

            return redirect()->route('pasien-ralan.show', Crypt::encryptString($request->no_rawat))
            ->with('message', 'Gagal, Status Sudah Bayar !');

        } else {

            RawatJalanDokter::insert([
                'no_rawat' => $request->no_rawat,
                'kd_jenis_prw' => $request->kode,
                'kd_dokter' => session('user')->nik,
                'tgl_perawatan' => date('Y-m-d'),
                'jam_rawat' => date('H:i:s'),
                'material' => $request->material,
                'bhp' => $request->bhp,
                'tarif_tindakandr' => $request->tarif_tindakandr,
                'kso' => $request->kso,
                'menejemen' => $request->menejemen,
                'biaya_rawat' => $request->tarif,
                'stts_bayar' => 'Belum',
            ]);

            return redirect()->route('pasien-ralan.show', Crypt::encryptString($request->no_rawat))
            ->with('message', 'Sukses Menyimpan Perawatan !');
        }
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

    public function destroy(Request $request, string $id)
    {
        $hapus = RawatJalanDokter::where('no_rawat', Crypt::decryptString($id))
        ->where('kd_jenis_prw', $request->kode)
        ->where('kd_dokter', session('user')->nik)
        ->where('tgl_perawatan', $request->tgl_perawatan)
        ->where('jam_rawat', $request->jam_rawat)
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
