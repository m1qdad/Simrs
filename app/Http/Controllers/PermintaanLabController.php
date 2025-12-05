<?php

namespace App\Http\Controllers;

use App\Models\PermintaanLab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class PermintaanLabController extends Controller
{
    public function index()
    {
        //
    }

    public function create($id)
    {
        $data['no_rawat'] = Crypt::decryptString($id);

        return view('permintaan_lab.create', $data);
    }

    public function create_ranap($id)
    {
        $data['no_rawat'] = Crypt::decryptString($id);

        return view('permintaan_lab.create_ranap', $data);
    }

    public function store(Request $request)
    {

        $maxnoorder = PermintaanLab::where('tgl_permintaan', date('Y-m-d'))
        ->max('noorder');

        if ($maxnoorder != null) {
            $tempnoorder = preg_replace('/[^0-9]/', '', $maxnoorder);
            $noorder = 'PK' . ++$tempnoorder;
        } else {
            $noorder = 'PK' . date('Ymd') . '0001';
        }

        $data = json_decode($request->data);

        DB::beginTransaction();

        try {
            DB::table('permintaan_lab')
            ->insert(
                [
                    'noorder' => $noorder,
                    'no_rawat' => $data[0][0],
                    'tgl_permintaan' => date('Y-m-d'),
                    'jam_permintaan' => date('H:i:s'),
                    'tgl_sampel' => '0000-00-00',
                    'jam_sampel' => '00:00:00',
                    'tgl_hasil' => '0000-00-00',
                    'jam_hasil' => '00:00:00',
                    'dokter_perujuk' => Auth::user()->username,
                    'status' => 'ralan',
                    'informasi_tambahan' => '-',
                    'diagnosa_klinis' => '-',

                ]
            );

            foreach ($data as $value) {
                DB::table('permintaan_pemeriksaan_lab')
                ->insert(
                    [
                        'noorder' => $noorder,
                        'kd_jenis_prw' => $value[1],
                        'stts_bayar' => 'Belum',
                    ]
                );
            }

            DB::commit();

            return json_encode(['status' => 'ok']);
        } catch (\Exception $e) {
            DB::rollback();

            return json_encode(['status' => 'gagal']);
        }
    }

    public function store_ranap(Request $request)
    {

        $maxnoorder = PermintaanLab::where('tgl_permintaan', date('Y-m-d'))
        ->max('noorder');

        if ($maxnoorder != null) {
            $tempnoorder = preg_replace('/[^0-9]/', '', $maxnoorder);
            $noorder = 'PK' . ++$tempnoorder;
        } else {
            $noorder = 'PK' . date('Ymd') . '0001';
        }

        $data = json_decode($request->data);

        DB::beginTransaction();

        try {
            DB::table('permintaan_lab')
            ->insert(
                [
                    'noorder' => $noorder,
                    'no_rawat' => $data[0][0],
                    'tgl_permintaan' => date('Y-m-d'),
                    'jam_permintaan' => date('H:i:s'),
                    'tgl_sampel' => '0000-00-00',
                    'jam_sampel' => '00:00:00',
                    'tgl_hasil' => '0000-00-00',
                    'jam_hasil' => '00:00:00',
                    'dokter_perujuk' => Auth::user()->username,
                    'status' => 'ranap',
                    'informasi_tambahan' => '-',
                    'diagnosa_klinis' => '-',

                ]
            );

            foreach ($data as $value) {
                DB::table('permintaan_pemeriksaan_lab')
                ->insert(
                    [
                        'noorder' => $noorder,
                        'kd_jenis_prw' => $value[1],
                        'stts_bayar' => 'Belum',
                    ]
                );
            }

            DB::commit();

            return json_encode(['status' => 'ok']);
        } catch (\Exception $e) {
            DB::rollback();

            return json_encode(['status' => 'gagal']);
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id, $id2)
    {
        $no_rawat = str_replace('-', '/', $id);

        DB::table('permintaan_lab')
        ->where('noorder', $id2)
        ->delete();

        return redirect()->route('pasien-ralan.show', Crypt::encryptString($no_rawat))->with(['message' => 'Sukses Menghapus Permintaan Lab', 'visible' => 'permintaan_lab']);
    }

    public function destroy_ranap($id, $id2)
    {
        $no_rawat = str_replace('-', '/', $id);

        DB::table('permintaan_lab')
        ->where('noorder', $id2)
        ->delete();

        return redirect()->route('pasien-ranap.show', Crypt::encryptString($no_rawat))->with(['message' => 'Sukses Menghapus Permintaan Lab', 'visible' => 'permintaan_lab']);
    }
}
