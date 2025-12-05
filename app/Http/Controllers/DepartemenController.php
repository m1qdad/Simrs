<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index(Request $request)
    {
        $data['departemen'] = Departemen::get();

        return view('departemen.index', $data);
    }

    public function create()
    {
        return view('departemen.create');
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
        ]);

        $cek = Pegawai::where('nik', $request->no_pegawai)->count();

        if ($cek > 0) {

            return redirect('pegawai/create')->with('message', 'No Pegawai Sudah Ada!');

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
                'bidang' => '-',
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

            return redirect('pegawai')->with('message', 'Sukses Menyimpan!');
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
            'bidang' => '-',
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

        return redirect('pegawai')->with('message', 'Sukses Update Data !');
    }

    public function destroy(string $id)
    {
        Pegawai::where('id', $id)->delete();

        return redirect('pegawai')->with('message', 'Sukses Delete Data !');
    }
}
