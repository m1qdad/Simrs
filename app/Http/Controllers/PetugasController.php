<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Petugas;
use Illuminate\Http\Request;

class PetugasController extends Controller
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

        $data['petugas'] = Petugas::join('jabatan', 'petugas.kd_jbtn', '=', 'jabatan.kd_jbtn')
        ->when($search, function ($query) use ($search) {
            return $query->where('nama', 'LIKE', "%{$search}%")
            ->orWhere('nip', $search);
        })
        ->orderBy('nip', 'DESC')
        ->paginate($number_paginate);

        $data['search'] = $search;
        $data['select'] = $select;

        return view('petugas.index', $data);
    }

    public function create()
    {
        $data['jabatan'] = Jabatan::get();

        return view('petugas.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'jk' => 'required',
            'tempat' => 'required',
            'tgl_lahir' => 'required',
            'golongan_darah' => 'required',
            'alamat' => 'required',
            'agama' => 'required',
            'no_telp' => 'required',
            'status' => 'required',
            'jabatan' => 'required',
            'email' => 'required',
        ]);

        Petugas::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'jk' => $request->jk == 'Pria' ? 'L' : 'P',
            'tmp_lahir' => $request->tempat,
            'tgl_lahir' => $request->tgl_lahir,
            'gol_darah' => $request->golongan_darah,
            'agama' => $request->agama,
            'stts_nikah' => $request->status,
            'alamat' => $request->alamat,
            'kd_jbtn' => $request->jabatan,
            'no_telp' => $request->no_telp,
            'email' => $request->email,
            'status' => '1',
        ]);

        return redirect()->route('petugas.index')
        ->with('message', 'Sukses Menyimpan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['petugas'] = Petugas::where('nip', $id)->first();
        $data['jabatan'] = Jabatan::get();

        return view('petugas.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'jk' => 'required',
            'tempat' => 'required',
            'tgl_lahir' => 'required',
            'golongan_darah' => 'required',
            'alamat' => 'required',
            'agama' => 'required',
            'no_telp' => 'required',
            'status_nikah' => 'required',
            'jabatan' => 'required',
            'email' => 'required',
            'status' => 'required',
        ]);

        Petugas::where('nip', $id)
        ->update([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'jk' => $request->jk == 'Pria' ? 'L' : 'P',
            'tmp_lahir' => $request->tempat,
            'tgl_lahir' => $request->tgl_lahir,
            'gol_darah' => $request->golongan_darah,
            'agama' => $request->agama,
            'stts_nikah' => $request->status_nikah,
            'alamat' => $request->alamat,
            'kd_jbtn' => $request->jabatan,
            'no_telp' => $request->no_telp,
            'email' => $request->email,
            'status' => $request->status,
        ]);

        return redirect()->route('petugas.index')
        ->with('message', 'Sukses Update!');
    }

    public function destroy(string $id)
    {
        Petugas::where('nip', $id)->delete();

        return redirect()->route('petugas.index')
        ->with('message', 'Sukses Hapus!');
    }

}
