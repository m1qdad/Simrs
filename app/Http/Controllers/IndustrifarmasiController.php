<?php

namespace App\Http\Controllers;

use App\Models\Industrifarmasi;
use Illuminate\Http\Request;

class IndustrifarmasiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $number_paginate = 10;

        $query = Industrifarmasi::query();

        if ($search) {
            $query->where('nama_industri', 'LIKE', "%{$search}%")
                  ->orWhere('kode_industri', 'LIKE', "%{$search}%");
            $number_paginate = 100;
        }

        $data['industrifarmasi'] = $query->orderBy('kode_industri', 'ASC')->paginate($number_paginate);
        $data['search'] = $search;

        return view('industrifarmasi.index', $data);
    }

    public function create()
    {
        return view('industrifarmasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_industri' => 'required|unique:industrifarmasi,kode_industri',
            'nama_industri' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'no_telp' => 'required',
        ]);

        Industrifarmasi::create([
            'kode_industri' => $request->kode_industri,
            'nama_industri' => $request->nama_industri,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'no_telp' => $request->no_telp,
        ]);

        return redirect('industrifarmasi')->with(['type' => 'success', 'message' => 'Data industri farmasi berhasil ditambahkan.']);
    }

    public function show(string $id)
    {
        // Biasanya tidak digunakan untuk CRUD standar, bisa diisi jika perlu halaman detail
    }

    public function edit(string $id)
    {
        $data['industrifarmasi'] = Industrifarmasi::where('kode_industri', $id)->firstOrFail();

        return view('industrifarmasi.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_industri' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'no_telp' => 'required',
        ]);

        $industri = Industrifarmasi::where('kode_industri', $id)->firstOrFail();

        $industri->update([
            'nama_industri' => $request->nama_industri,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'no_telp' => $request->no_telp,
        ]);

        return redirect('industrifarmasi')->with(['type' => 'success','message' => 'Data industri farmasi berhasil diperbarui.']);
    }

    public function destroy(string $id)
    {
        try {
            $industri = Industrifarmasi::where('kode_industri', $id)->firstOrFail();
            $industri->delete();

            return redirect('industrifarmasi')->with(['type' => 'success','message' => 'Data industri farmasi berhasil dihapus.']);
        } catch (\Illuminate\Database\QueryException $ex) {
            return redirect('industrifarmasi')->with(['type' => 'danger', 'message' => 'Gagal menghapus data. Data mungkin sedang digunakan.']);
        }
    }
}
