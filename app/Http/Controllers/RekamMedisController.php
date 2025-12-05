<?php

namespace App\Http\Controllers;

use App\Models\BahasaPasien;
use App\Models\CacatFisik;
use App\Models\Pasien;
use App\Models\Penjamin;
use App\Models\SetNoRekamMedis;
use App\Models\SukuBangsa;
use Illuminate\Http\Request;

class RekamMedisController extends Controller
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

        $data['data'] = Pasien::join('penjab', 'penjab.kd_pj', '=', 'pasien.kd_pj')
        ->when($search, function ($query) use ($search) {
            return $query->where('tgl_lahir', 'LIKE', "%{$search}%")
            ->orWhere('nm_pasien', 'LIKE', "%{$search}%")
            ->orWhere('no_rkm_medis', $search)
            ->orWhere('no_ktp', $search);
        })
        ->orderBy('no_rkm_medis', 'DESC')
        ->paginate($number_paginate);

        $data['search'] = $search;
        $data['select'] = $select;

        return view('rekam-medis.index', $data);
    }

    public function create()
    {
        $data['penjamin'] = Penjamin::select('kd_pj', 'png_jawab')->get();
        $data['suku_bangsa'] = SukuBangsa::get();
        $data['bahasa_pasien'] = BahasaPasien::get();
        $data['cacat_fisik'] = CacatFisik::get();

        return view('rekam-medis.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_identitas' => 'required',
            'nama_pasien' => 'required',
            'tempat' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'nama_ibu' => 'required',
            'alamat' => 'required',
            'golongan_darah' => 'required',
            'suku_bangsa' => 'required',
            'bahasa_pasien' => 'required',
            'cacat_fisik' => 'required',
            'pekerjaan' => 'required',
            'status_nikah' => 'required',
            'agama' => 'required',
            'no_telpon' => 'required',
            'email' => 'required',
            'penjamin' => 'required',
            'no_bpjs' => 'required',
            'keluarga' => 'required',
            'nama_keluarga' => 'required',
            'pekerjaan_pj' => 'required',
            'alamat_pj' => 'required',
        ]);

        $cek = Pasien::where('no_ktp', $request->no_identitas)
        ->count();

        if ($cek > 0) {

            return redirect()->route('pasien.create')->with('message', 'Nomor identitas sudah ada!');

        } else {

            $max = SetNoRekamMedis::first();

            $rekam_medis = ($max->no_rkm_medis == null) ? sprintf('%09d', 1) : sprintf('%09d', ++$max->no_rkm_medis);

            //$umur = Carbon::parse($request->tanggal_lahir)->diffInYears(Carbon::now());

            Pasien::insert([
                'no_rkm_medis' => $rekam_medis,
                'no_ktp' => $request->no_identitas,
                'nm_pasien' => $request->nama_pasien,
                'tmp_lahir' => $request->tempat,
                'tgl_lahir' => $request->tanggal_lahir,
                'jk' => $request->jenis_kelamin,
                'umur' => 0,
                'nm_ibu' => $request->nama_ibu,
                'alamat' => $request->alamat,
                'kd_kel' => 1,
                'kd_kec' => 1,
                'kd_kab' => 1,
                'kd_prop' => 1,
                'gol_darah' => $request->golongan_darah,
                'pekerjaan' => $request->pekerjaan,
                'stts_nikah' => $request->status_nikah,
                'agama' => $request->agama,
                'no_tlp' => $request->no_telpon,
                'email' => $request->email,
                'pnd' => '-',
                'perusahaan_pasien' => '-',
                'suku_bangsa' => $request->suku_bangsa,
                'bahasa_pasien' => $request->bahasa_pasien,
                'cacat_fisik' => $request->cacat_fisik,
                'no_peserta' => $request->no_bpjs,
                'kd_pj' => $request->penjamin,
                'keluarga' => $request->keluarga,
                'namakeluarga' => $request->nama_keluarga,
                'pekerjaanpj' => $request->pekerjaan_pj,
                'alamatpj' => $request->alamat_pj,
                'kelurahanpj' => 1,
                'kecamatanpj' => 1,
                'kabupatenpj' => 1,
                'propinsipj' => 1,
                'tgl_daftar' => date('Y-m-d'),
                'nip' => '',
            ]);

            SetNoRekamMedis::truncate();
            SetNoRekamMedis::insert(['no_rkm_medis' => $rekam_medis]);

            return redirect()->route('rekam-medis.index')->with('message', 'Data berhasil disimpan!');
        }
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['pasien'] = Pasien::where('no_rkm_medis', $id)->first();
        $data['penjamin'] = Penjamin::select('kd_pj', 'png_jawab')->get();
        $data['suku_bangsa'] = SukuBangsa::get();
        $data['bahasa_pasien'] = BahasaPasien::get();
        $data['cacat_fisik'] = CacatFisik::get();

        return view('rekam-medis.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'rekam_medis' => 'required',
            'no_identitas' => 'required',
            'nama_pasien' => 'required',
            'tempat' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'nama_ibu' => 'required',
            'alamat' => 'required',
            'golongan_darah' => 'required',
            'pekerjaan' => 'required',
            'status_nikah' => 'required',
            'agama' => 'required',
            'no_telpon' => 'required',
            'email' => 'required',
            'pendidikan' => 'required',
            'no_bpjs' => 'required',
            'penjamin' => 'required',
            'keluarga' => 'required',
            'nama_keluarga' => 'required',
            'penjamin' => 'required',
            'keluarga' => 'required',
            'nama_keluarga' => 'required',
            'pekerjaan_pj' => 'required',
            'alamat_pj' => 'required',
        ]);

        Pasien::where('no_rkm_medis', $request->rekam_medis)
        ->update([
            'no_ktp' => $request->no_identitas,
            'nm_pasien' => $request->nama_pasien,
            'tmp_lahir' => $request->tempat,
            'tgl_lahir' => $request->tanggal_lahir,
            'jk' => $request->jenis_kelamin,
            'nm_ibu' => $request->nama_ibu,
            'alamat' => $request->alamat,
            'gol_darah' => $request->golongan_darah,
            'pekerjaan' => $request->pekerjaan,
            'stts_nikah' => $request->status_nikah,
            'agama' => $request->agama,
            'no_tlp' => $request->no_telpon,
            'email' => $request->email,
            'pnd' => $request->pendidikan,
            'no_peserta' => $request->no_bpjs,
            'kd_pj' => $request->penjamin,
            'keluarga' => $request->keluarga,
            'namakeluarga' => $request->nama_keluarga,
            'pekerjaanpj' => $request->pekerjaan_pj,
            'alamatpj' => $request->alamat_pj,
        ]);

        return redirect()->route('rekam-medis.index')->with('message', 'Data berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        try {
            //pastikan set_no_rkm_medis di set ulang di database
            Pasien::where('no_rkm_medis', $id)->delete();

            return redirect()->route('rekam-medis.index')->with('message', 'Data berhasil dihapus!');

        } catch (\Illuminate\Database\QueryException $ex) {

            return redirect()->route('rekam-medis.index')->with('message', 'Data gagal dihapus!');

        }
    }
}
