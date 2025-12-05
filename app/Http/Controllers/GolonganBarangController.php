<?php

namespace App\Http\Controllers;

use App\Models\GolonganBarang;
use Illuminate\Http\Request;

class GolonganBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [
            'title' => 'Manajemen Golongan Barang',
            'golonganBarang' => GolonganBarang::orderBy('kode', 'desc')->paginate(10),
        ];

        return view('GolonganBarang.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('GolonganBarang.create', ['title' => 'Tambah Golongan Barang']);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:golongan_barang,kode|max:50',
            'nama' => 'required|max:255',
        ]);

        GolonganBarang::create($request->all());

        return redirect()->route('golongan-barang.index')
                        ->with('success', 'Golongan barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\GolonganBarang  $golonganBarang
     * @return \Illuminate\Http\Response
     */
    public function show(GolonganBarang $golonganBarang)
    {
        // Biasanya tidak digunakan jika sudah ada halaman edit, tapi bisa untuk detail view
        return view('GolonganBarang.show', compact('golonganBarang'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\GolonganBarang  $golonganBarang
     * @return \Illuminate\Http\Response
     */
    public function edit(GolonganBarang $golonganBarang)
    {
        return view('GolonganBarang.edit', ['title' => 'Edit Golongan Barang', 'golonganBarang' => $golonganBarang]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GolonganBarang  $golonganBarang
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GolonganBarang $golonganBarang)
    {
        $request->validate([
            'kode' => 'required|max:50|unique:golongan_barang,kode,' . $golonganBarang->getKey(),
            'nama' => 'required|max:255',
        ]);

        $golonganBarang->update($request->all());

        return redirect()->route('golongan-barang.index')
                        ->with('success', 'Golongan barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\GolonganBarang  $golonganBarang
     * @return \Illuminate\Http\Response
     */
    public function destroy(GolonganBarang $golonganBarang)
    {
        $golonganBarang->delete();

        return redirect()->route('golongan-barang.index')
                        ->with('success', 'Golongan barang berhasil dihapus.');
    }
}
