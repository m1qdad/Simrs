<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Spesialis;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index(Request $request)
    {
        $data['dokter'] = Dokter::join('spesialis', 'spesialis.kd_sps', '=', 'dokter.kd_sps')
        ->orderBy('nm_dokter', 'ASC')
        ->get();

        return view('dokter.index', $data);
    }

    public function create()
    {
        $data['spesialis'] = Spesialis::get();

        return view('dokter.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'nama' => 'required',
            'jk' => 'required',
            'tempat' => 'required',
            'tgl_lahir' => 'required',
            'gd' => 'required',
            'alamat' => 'required',
            'agama' => 'required',
            'no_telp' => 'required',
            'status' => 'required',
            'spesialis' => 'required',
            'alumni' => 'required',
            'no_ijin' => 'required',
        ]);

        Dokter::create([
            'kd_dokter' => $request->nik,
            'nm_dokter' => $request->nama,
            'jk' => $request->jk == 'Pria' ? 'L' : 'P',
            'tmp_lahir' => $request->tempat,
            'tgl_lahir' => $request->tgl_lahir,
            'gol_drh' => $request->gd,
            'agama' => $request->agama,
            'almt_tgl' => $request->alamat,
            'no_telp' => $request->no_telp,
            'stts_nikah' => $request->status,
            'kd_sps' => $request->spesialis,
            'alumni' => $request->alumni,
            'no_ijn_praktek' => $request->no_ijin,
            'status' => '1',
        ]);

        return redirect('dokter')->with(['type' => 'success', 'message' => 'Success...']);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['dokter'] = Dokter::where('kd_dokter', $id)->first();
        $data['spesialis'] = Spesialis::get();

        return view('dokter.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
            'jk' => 'required',
            'tempat' => 'required',
            'tgl_lahir' => 'required',
            'gd' => 'required',
            'alamat' => 'required',
            'agama' => 'required',
            'no_telp' => 'required',
            'status' => 'required',
            'spesialis' => 'required',
            'alumni' => 'required',
            'no_ijin' => 'required',
        ]);

        Dokter::where('kd_dokter', $id)
        ->update([
            'nm_dokter' => $request->nama,
            'jk' => $request->jk,
            'tmp_lahir' => $request->tempat,
            'tgl_lahir' => $request->tgl_lahir,
            'gol_drh' => $request->gd,
            'agama' => $request->agama,
            'almt_tgl' => $request->alamat,
            'no_telp' => $request->no_telp,
            'stts_nikah' => $request->status,
            'kd_sps' => $request->spesialis,
            'alumni' => $request->alumni,
            'no_ijn_praktek' => $request->no_ijin,
            'status' => $request->status_aktif,
        ]);

        return redirect('dokter')->with(['type' => 'success','message' => 'Success...']);
    }

    public function destroy(string $id)
    {
        Dokter::where('kd_dokter', $id)->delete();

        return redirect('dokter')->with(['type' => 'success','message' => 'Success...']);
    }
}
