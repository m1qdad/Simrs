<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penjamin;

class PenjaminController extends Controller
{

    public function index(Request $request)
    {
        $data['penjamin'] = Penjamin::get();

        return view('penjamin.index', $data); 
    }

    public function create()
    {
        return view('penjamin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'penanggung_jawab' => 'required',
            'nama_perusahaan' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'attn' => 'required',
        ]);

        Penjamin::create([
            'kd_pj' => $request->kode,
            'png_jawab' => $request->penanggung_jawab,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat_asuransi' => $request->alamat,
            'no_telp' => $request->no_telp,
            'attn' => $request->attn,
            'status' => '1'
        ]);

        return redirect('penjamin')->with(['type' => 'success', 'message' => 'Success...']);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['penjamin'] = Penjamin::where('kd_pj', $id)->first();

        return view('penjamin.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode' => 'required',
            'penanggung_jawab' => 'required',
            'nama_perusahaan' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'attn' => 'required',
            'status' => 'required',
        ]);

        Penjamin::where('kd_pj', $id)
        ->update([
            'png_jawab' => $request->penanggung_jawab,
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat_asuransi' => $request->alamat,
            'no_telp' => $request->no_telp,
            'attn' => $request->attn,
            'status' => $request->status,
        ]);

        return redirect('penjamin')->with(['type' => 'success','message' => 'Success...']);
    }

    public function destroy(string $id)
    {
        Penjamin::where('kd_pj', $id)->delete();

        return redirect('penjamin')->with(['type' => 'success','message' => 'Success...']);
    }
}
