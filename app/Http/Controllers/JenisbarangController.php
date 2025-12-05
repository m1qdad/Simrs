<?php

namespace App\Http\Controllers;

use App\Models\Jenisbarang;
use Illuminate\Http\Request;

class JenisbarangController extends Controller
{
    public function index(Request $request)
    {

        $jenisbarang = Jenisbarang::paginate(10);
        // $search = $request->search;
        // $select = $request->select;

        // if (empty($search)) {
        //     $number_paginate = 10;
        // } else {
        //     $number_paginate = 100;
        // }

        // $data['jenisbarang'] = Jenisbarang::select(
        //     'kdjns',
        //     'nama',
        //     'keterangan'
        // )
        // ->when($search, function ($query) use ($search) {
        //     return $query->where('kdjns', 'LIKE', "%{$search}%")
        //     ->orWhere('nama', 'LIKE', "%{$search}%");
        // })->paginate($number_paginate);

        // $data['search'] = $search;
        // $data['select'] = $select;

        return view('jenisbarang.index', compact('jenisbarang'));
    }

    public function create()
    {
        $data['max_kode'] = Jenisbarang::max('kdjns');

        return view('jenisbarang.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            // pemanggilan dari class name dari form create
            'kode' => 'required|max:4',
            'nama' => 'required',
            'keterangan' => 'required',
        ], [
            'kode.max' => 'Maximal Isian kode adalah 4 karakter',
            'Satuan.required' => 'Isian Wajib Di isi',
            'kode.unique' => 'Kode sudah digunakan, Silahkan gunakan kode lain',
        ]);

        Jenisbarang::create([
            'kdjns' => $request->kode,
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('jenis-barang')->with(['type' => 'success', 'message' => 'Success...']);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['jenisbarang'] = Jenisbarang::where('kdjns', $id)->first();

        return view('jenisbarang.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            // pemanggilan dari class name dari form create
            'kode' => 'required',
            'nama' => 'required',
            'keterangan' => 'required',
        ]);

        Jenisbarang::where('kdjns', $id)
        ->update([
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('jenis-barang')->with(['type' => 'success','message' => 'Success...']);
    }

    public function destroy(string $id)
    {
        Jenisbarang::where('kdjns', $id)->delete();

        return redirect('jenis-barang')->with(['type' => 'success','message' => 'Success...']);
    }

    public function search(Request $request)
    {

        $search = $request->search;
        $select = $request->select;

        if (empty($search)) {
            $number_paginate = 10;
        } else {
            $number_paginate = 100;
        }

        $data['jenisbarang'] = Jenisbarang::select(
            'kdjns',
            'nama',
            'keterangan'
        )
        ->when($search, function ($query) use ($search) {
            return $query->where('kdjns', 'LIKE', "%{$search}%")
            ->orWhere('nama', 'LIKE', "%{$search}%");
        })->paginate($number_paginate);

        $data['search'] = $search;
        $data['select'] = $select;

        return view('jenisbarang.index', $data);
        // $search = $request->get('search');
        // $result = Jenisbarang::where('kdjns', 'LIKE', $search . '%')
        // ->orWhere('nama', 'LIKE', $search . '%')
        // ->limit(10)
        // ->get();

        // return response()->json($result);
    }
}
