<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Spesialis;

class SpesialisController extends Controller
{

    public function index(Request $request)
    {
        $data['spesialis'] = Spesialis::get();

        return view('spesialis.index', $data); 
    }

    public function create()
    {
        $data['max_kode'] = Spesialis::max('kd_sps');

        return view('spesialis.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
        ]);

        Spesialis::create([
            'kd_sps' => $request->kode,
            'nm_sps' => $request->nama,
        ]);

        return redirect('spesialis')->with(['type' => 'success', 'message' => 'Success...']);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['spesialis'] = Spesialis::where('kd_sps', $id)->first();

        return view('spesialis.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
        ]);

        Spesialis::where('kd_sps', $id)
        ->update([
            'nm_sps' => $request->nama
        ]);

        return redirect('spesialis')->with(['type' => 'success','message' => 'Success...']);
    }

    public function destroy(string $id)
    {
        Spesialis::where('kd_sps', $id)->delete();

        return redirect('spesialis')->with(['type' => 'success','message' => 'Success...']);
    }
}
