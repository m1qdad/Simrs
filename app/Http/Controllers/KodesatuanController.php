<?php

namespace App\Http\Controllers;

use App\Models\Kodesatuan;
use Illuminate\Http\Request;

class KodesatuanController extends Controller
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

        $data['kodesatuan'] = Kodesatuan::select(
            'kode_sat',
            'satuan'
        )
        ->when($search, function ($query) use ($search) {
            return $query->where('kode_sat', 'LIKE', "%{$search}%")
            ->orWhere('satuan', 'LIKE', "%{$search}%");
        })->paginate($number_paginate);

        $data['search'] = $search;
        $data['select'] = $select;

        return view('kode_satuan.index', $data);
    }

    public function create()
    {
        $data['max_kode'] = Kodesatuan::max('kode_sat');

        return view('kode_satuan.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            // pemanggilan dari class name dari form create
            'kode' => 'required|unique:kodesatuan,kode_sat|max:4',
            'Satuan' => 'required',
        ], [
            'kode.max' => 'Maximal Isian kode adalah 4 karakter',
            'Satuan.required' => 'Isian Wajib Di isi',
            'kode.unique' => 'Kode sudah digunakan, Silahkan gunakan kode lain',

        ]);

        Kodesatuan::create([
            'kode_sat' => $request->kode,
            'satuan' => $request->Satuan,
        ]);

        return redirect('kodesatuan')->with(['type' => 'success', 'message' => 'Success...']);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data['kodesatuan'] = Kodesatuan::where('kode_sat', $id)->first();

        return view('kode_satuan.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode' => 'required',
            'Satuan' => 'required',
        ]);

        Kodesatuan::where('kode_sat', $id)
        ->update([
            'satuan' => $request->Satuan,
        ]);

        return redirect('kodesatuan')->with(['type' => 'success','message' => 'Success...']);
    }

    public function destroy(string $id)
    {
        Kodesatuan::where('kode_sat', $id)->delete();

        return redirect('kodesatuan')->with(['type' => 'success','message' => 'Success...']);
    }
}
