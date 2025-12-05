<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisPerawatan;
use App\Models\KategoriPerawatan;
use App\Models\Penjamin;
use App\Models\Poliklinik;

class JenisPerawatanRalanController extends Controller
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

        $data['jenis_perawatan_ralan'] = JenisPerawatan::select(
            'kd_jenis_prw',
            'nm_perawatan',
            'nm_kategori',
            'material',
            'bhp',
            'tarif_tindakandr',
            'tarif_tindakanpr',
            'kso',
            'menejemen',
            'total_byrdr',
            'total_byrpr',
            'total_byrdrpr',
            'png_jawab',
            'nm_poli',
            'jns_perawatan.status'
        )
        ->when($search, function ($query) use ($search) {
            return $query->where('kd_jenis_prw', 'LIKE', "%{$search}%")
            ->orWhere('nm_perawatan', 'LIKE', "%{$search}%");
        })
        ->join('kategori_perawatan', 'kategori_perawatan.kd_kategori', '=', 'jns_perawatan.kd_kategori')
        ->join('penjab', 'penjab.kd_pj', '=', 'jns_perawatan.kd_pj')
        ->join('poliklinik', 'poliklinik.kd_poli', '=', 'jns_perawatan.kd_poli')
        ->orderBy('kd_jenis_prw', 'DESC')
        ->paginate($number_paginate);

        $data['search'] = $search;
        $data['select'] = $select;

        return view('jenis_perawatan_ralan.index', $data); 
    }

    public function create()
    {
        $data['max_kode'] = JenisPerawatan::max('kd_jenis_prw');
        $data['kategori_perawatan'] = KategoriPerawatan::get();
        $data['penjamin'] = Penjamin::get();
        $data['poliklinik'] = Poliklinik::get();

        return view('jenis_perawatan_ralan.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
            'kategori' => 'required',
            'material' => 'required',
            'bhp' => 'required',
            'tarif_dokter' => 'required',
            'tarif_perawat' => 'required',
            'kso' => 'required',
            'manajemen' => 'required',
            'total_tarif_dokter' => 'required',
            'total_tarif_perawat' => 'required',
            'penjamin' => 'required',
            'poliklinik' => 'required'
        ]);

        JenisPerawatan::create([
            'kd_jenis_prw' => $request->kode,
            'nm_perawatan' => $request->nama,
            'kd_kategori' => $request->kategori,
            'material' => $request->material,
            'bhp' => $request->bhp,
            'tarif_tindakandr' => $request->tarif_dokter,
            'tarif_tindakanpr' => $request->tarif_perawat,
            'kso' => $request->kso,
            'menejemen' => $request->manajemen,
            'total_byrdr' => $request->total_tarif_dokter,
            'total_byrpr' => $request->total_tarif_perawat,
            'total_byrdrpr' => $request->total_tarif_dokter_perawat,
            'kd_pj' => $request->penjamin,
            'kd_poli' => $request->poliklinik,
            'status' => '1'
        ]);

        return redirect('jenis_perawatan_ralan')->with(['type' => 'success', 'message' => 'Success...']);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['jenis_perawatan_ralan'] = JenisPerawatan::where('kd_jenis_prw', $id)->first();

        $data['kategori_perawatan'] = KategoriPerawatan::get();
        $data['penjamin'] = Penjamin::get();
        $data['poliklinik'] = Poliklinik::get();

        return view('jenis_perawatan_ralan.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
            'kategori' => 'required',
            'material' => 'required',
            'bhp' => 'required',
            'tarif_dokter' => 'required',
            'tarif_perawat' => 'required',
            'kso' => 'required',
            'manajemen' => 'required',
            'total_tarif_dokter' => 'required',
            'total_tarif_perawat' => 'required',
            'penjamin' => 'required',
            'poliklinik' => 'required',
            'status' => 'required'
        ]);

        JenisPerawatan::where('kd_jenis_prw', $id)
        ->update([
            'nm_perawatan' => $request->nama,
            'kd_kategori' => $request->kategori,
            'material' => $request->material,
            'bhp' => $request->bhp,
            'tarif_tindakandr' => $request->tarif_dokter,
            'tarif_tindakanpr' => $request->tarif_perawat,
            'kso' => $request->kso,
            'menejemen' => $request->manajemen,
            'total_byrdr' => $request->total_tarif_dokter,
            'total_byrpr' => $request->total_tarif_perawat,
            'total_byrdrpr' => $request->total_tarif_dokter_perawat,
            'kd_pj' => $request->penjamin,
            'kd_poli' => $request->poliklinik,
            'status' => $request->status
        ]);

        return redirect('jenis_perawatan_ralan')->with(['type' => 'success','message' => 'Success...']);
    }

    public function destroy(string $id)
    {
        JenisPerawatan::where('kd_jenis_prw', $id)->delete();

        return redirect('jenis_perawatan_ralan')->with(['type' => 'success','message' => 'Success...']);
    }
}
