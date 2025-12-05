<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Departemen;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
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

        $data['pegawai'] = Pegawai::select(
            'id',
            'nik',
            'pegawai.nama as nama_pegawai',
            'jk',
            'tmp_lahir',
            'tgl_lahir',
            'no_ktp',
            'jbtn',
            'departemen.nama as nama_departemen',
            'bidang',
            'stts_aktif'
        )
        ->when($search, function ($query) use ($search) {
            return $query->where('nik', '=', "%{$search}%")
            ->orWhere('pegawai.nama', 'LIKE', "%{$search}%");
        })
        ->join('departemen', 'pegawai.departemen', '=', 'departemen.dep_id')
        ->orderBy('nik', 'DESC')
        ->paginate($number_paginate);

        $data['search'] = $search;
        $data['select'] = $select;

        return view('pegawai.index', $data);
    }

    public function create()
    {
        $data['departemen'] = Departemen::get();
        $data['bidang'] = Bidang::get();

        return view('pegawai.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_pegawai' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'tempat' => 'required',
            'tanggal_lahir' => 'required',
            'no_ktp' => 'required',
            'jabatan' => 'required',
            'departemen' => 'required',
            'bidang' => 'required',
        ]);

        $cek = Pegawai::where('nik', $request->no_pegawai)
        ->count();

        if ($cek > 0) {

            return redirect('pegawai/create')
            ->with('message', 'No Pegawai Sudah Ada!')
            ->withInput();

        } else {

            Pegawai::insert([
                'nik' => $request->no_pegawai,
                'nama' => $request->nama,
                'jk' => $request->jenis_kelamin,
                'jbtn' => $request->jabatan,
                'jnj_jabatan' => '-',
                'kode_kelompok' => '-',
                'kode_resiko' => '-',
                'kode_emergency' => '-',
                'departemen' => $request->departemen,
                'bidang' => $request->bidang,
                'stts_wp' => '-',
                'stts_kerja' => '-',
                'npwp' => '0',
                'pendidikan' => '-',
                'gapok' => '0',
                'tmp_lahir' => $request->tempat,
                'tgl_lahir' => $request->tanggal_lahir,
                'alamat' => '-',
                'kota' => '-',
                'mulai_kerja' => date('Y-m-d'),
                'ms_kerja' => '<1',
                'indexins' => '-',
                'bpd' => 'T',
                'rekening' => '-',
                'stts_aktif' => 'AKTIF',
                'wajibmasuk' => '0',
                'pengurang' => '0',
                'indek' => '0',
                'mulai_kontrak' => date('Y-m-d'),
                'cuti_diambil' => '0',
                'dankes' => '0',
                'photo' => 'pages/pegawai/photo/',
                'no_ktp' => $request->no_ktp,
            ]);

            return redirect('pegawai')
            ->with('message', 'Sukses Menyimpan!');
        }
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['pegawai'] = Pegawai::where('id', $id)->first();
        $data['departemen'] = Departemen::get();
        $data['bidang'] = Bidang::get();

        return view('pegawai.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'no_pegawai' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'tempat' => 'required',
            'tanggal_lahir' => 'required',
            'no_ktp' => 'required',
            'jabatan' => 'required',
            'departemen' => 'required',
            'bidang' => 'required',
            'status' => 'required',
        ]);

        Pegawai::where('id', $id)
        ->update([
            'nik' => $request->no_pegawai,
            'nama' => $request->nama,
            'jk' => $request->jenis_kelamin,
            'jbtn' => $request->jabatan,
            'jnj_jabatan' => '-',
            'kode_kelompok' => '-',
            'kode_resiko' => '-',
            'kode_emergency' => '-',
            'departemen' => $request->departemen,
            'bidang' => $request->bidang,
            'stts_wp' => '-',
            'stts_kerja' => '-',
            'npwp' => '0',
            'pendidikan' => '-',
            'gapok' => '0',
            'tmp_lahir' => $request->tempat,
            'tgl_lahir' => $request->tanggal_lahir,
            'alamat' => '-',
            'kota' => '-',
            'mulai_kerja' => date('Y-m-d'),
            'ms_kerja' => '<1',
            'indexins' => '-',
            'bpd' => 'T',
            'rekening' => '-',
            'stts_aktif' => $request->status,
            'wajibmasuk' => '0',
            'pengurang' => '0',
            'indek' => '0',
            'mulai_kontrak' => date('Y-m-d'),
            'cuti_diambil' => '0',
            'dankes' => '0',
            'photo' => 'pages/pegawai/photo/',
            'no_ktp' => $request->no_ktp,
        ]);

        return redirect('pegawai')
        ->with('message', 'Sukses Update Data !');
    }

    public function destroy(string $id)
    {
        try {

            Pegawai::where('id', $id)->delete();

            return redirect()->route('pegawai.index')->with('message', 'Sukses Menghapus Data !');

        } catch (\Illuminate\Database\QueryException $ex) {

            return redirect()->route('pegawai.index')->with('message', 'Tidak dapat menghapus data berelasi! (Hubungi admin untuk fix masalah)');

        }
    }

}
