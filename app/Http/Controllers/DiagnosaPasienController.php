<?php

namespace App\Http\Controllers;

use App\Models\DiagnosaPasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class DiagnosaPasienController extends Controller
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
        $request->validate([
            'no_rawat' => 'required',
            'kode' => 'required',
        ]);

        DiagnosaPasien::insert([
            'no_rawat' => $request->no_rawat,
            'kd_penyakit' => $request->kode,
            'status' => 'Ralan',
            'prioritas' => 1,
            'status_penyakit' => 'Baru',
        ]);

        return redirect()->route('pasien-ralan.show', Crypt::encryptString($request->no_rawat))
        ->with('message', 'Sukses Menyimpan!');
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
        $hapus = DiagnosaPasien::where('no_rawat', Crypt::decryptString($id))
        ->where('kd_penyakit', $request->kd_penyakit)
        ->where('status', $request->status_diagnosa_pasien)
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
