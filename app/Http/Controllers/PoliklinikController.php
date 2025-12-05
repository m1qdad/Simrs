<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Poliklinik;

class PoliklinikController extends Controller
{

    public function index(Request $request)
    {
        $data['poliklinik'] = Poliklinik::get();

        return view('poliklinik.index', $data); 
    }

    public function create()
    {
        return view('poliklinik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
            'registrasi' => 'required',
            'registrasi_lama' => 'required',
        ]);

        $poliklinik = Poliklinik::create([
            'kd_poli' => $request->kode,
            'nm_poli' => $request->nama,
            'registrasi' => $request->registrasi,
            'registrasilama' => $request->registrasi_lama,
            'status' => '1'
        ]);

        return redirect('poliklinik')->with(['type' => 'success', 'message' => 'Success...']);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['poliklinik'] = Poliklinik::where('kd_poli', $id)->first();

        return view('poliklinik.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required',
            'registrasi' => 'required',
            'registrasi_lama' => 'required',
            'status' => 'required',
        ]);

        Poliklinik::where('kd_poli', $id)
        ->update([
            'nm_poli' => $request->nama,
            'registrasi' => $request->registrasi,
            'registrasilama' => $request->registrasi_lama,
            'status' => $request->status,
        ]);

        return redirect('poliklinik')->with(['type' => 'success','message' => 'Success...']);
    }

    public function destroy(string $id)
    {
        Poliklinik::where('kd_poli', $id)->delete();

        return redirect('poliklinik')->with(['type' => 'success','message' => 'Success...']);
    }

}
