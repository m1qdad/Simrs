<?php

namespace App\Http\Controllers;

use App\Models\DataBarang;
use App\Models\Dokter;
use App\Models\Icd9;
use App\Models\JenisPerawatan;
use App\Models\JenisPerawatanLab;
use App\Models\Kodesatuan;
use App\Models\Pasien;
use App\Models\Pegawai;
use App\Models\Penjamin;
use App\Models\Penyakit;
use App\Models\Poliklinik;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function pegawai(Request $request)
    {
        $search = $request->get('nama');
        $result = Pegawai::select('nik', 'nama', 'jk', 'tmp_lahir', 'tgl_lahir', 'alamat')
        ->where('nama', 'LIKE', $search . '%')
        ->limit(10)
        ->get();

        return response()->json($result);
    }

    public function pasien(Request $request)
    {
        $search = $request->get('no_ktp');
        $result = Pasien::select('no_ktp', 'no_rkm_medis', 'nm_pasien', 'no_tlp', 'tgl_lahir', 'tgl_daftar', 'keluarga', 'namakeluarga', 'alamatpj', 'no_peserta', 'png_jawab')
        ->join('penjab', 'pasien.kd_pj', '=', 'penjab.kd_pj')
        ->where('no_ktp', 'LIKE', $search . '%')
        ->limit(10)
        ->get();

        return response()->json($result);
    }

    public function pasienrm(Request $request)
    {
        $search = $request->get('no_rm');
        $result = Pasien::select('no_ktp', 'no_rkm_medis', 'nm_pasien', 'no_tlp', 'tgl_lahir', 'tgl_daftar', 'keluarga', 'namakeluarga', 'alamatpj', 'no_peserta')
        ->where('no_rkm_medis', 'LIKE', $search . '%')
        ->limit(10)
        ->get();

        return response()->json($result);
    }

    public function dokter(Request $request)
    {
        $search = $request->get('search');
        $result = Dokter::select('kd_dokter', 'nm_dokter')
        ->where('nm_dokter', 'LIKE', '%' . $search . '%')
        ->where('status', '=', '1')
        ->orderBy('kd_dokter', 'ASC')
        ->limit(10)
        ->get();

        return response()->json($result);
    }

    public function poliklinik(Request $request)
    {
        $search = $request->get('search');
        $result = Poliklinik::select('kd_poli', 'nm_poli')
        ->where('nm_poli', 'LIKE', $search . '%')
        ->where('status', '=', '1')
        ->orderBy('kd_poli', 'ASC')
        ->limit(10)
        ->get();

        return response()->json($result);
    }

    public function penjamin(Request $request)
    {
        $search = $request->get('search');
        $result = Penjamin::select('kd_pj', 'png_jawab')
        ->where('status', '=', '1')
        ->where('png_jawab', 'LIKE', "{$search}%")
        ->get();

        return response()->json($result);
    }

    public function diagnosa(Request $request)
    {
        $search = $request->get('search');
        $result = Penyakit::select('kd_penyakit', 'nm_penyakit', 'ciri_ciri')
        ->where('nm_penyakit', 'LIKE', $search . '%')
        ->orWhere('kd_penyakit', 'LIKE', $search . '%')
        ->orderBy('kd_penyakit', 'ASC')
        ->get();

        return response()->json($result);
    }

    public function prosedur(Request $request)
    {
        $search = $request->get('search');
        $result = Icd9::select('kode', 'deskripsi_panjang', 'deskripsi_pendek')
        ->where('kode', 'LIKE', $search . '%')
        ->orWhere('deskripsi_panjang', 'LIKE', $search . '%')
        ->orderBy('kode', 'ASC')
        ->get();

        return response()->json($result);
    }

    public function perawatan(Request $request)
    {
        $search = $request->get('search');
        $result = JenisPerawatan::where('kd_jenis_prw', 'LIKE', $search . '%')
        ->orWhere('nm_perawatan', 'LIKE', $search . '%')
        ->limit(10)
        ->get();

        return response()->json($result);
    }

    public function obat(Request $request)
    {
        $search = $request->get('search');
        $result = DataBarang::join('gudangbarang', 'gudangbarang.kode_brng', '=', 'databarang.kode_brng')
        ->join('bangsal', 'bangsal.kd_bangsal', '=', 'gudangbarang.kd_bangsal')
        ->where('databarang.nama_brng', 'LIKE', '%' . $search . '%')
        ->limit(20)
        ->get();

        return response()->json($result);
    }

    public function perawatanLab(Request $request)
    {
        $search = $request->get('search');
        $result = JenisPerawatanLab::where('kd_jenis_prw', 'LIKE', $search . '%')
        ->orWhere('nm_perawatan', 'LIKE', $search . '%')
        ->limit(10)
        ->get();

        return response()->json($result);
    }

    public function kodesatuan(Request $request)
    {
        $search = $request->get('search');
        $result = Kodesatuan::where('kode_sat', 'LIKE', $search . '%')
        ->orWhere('satuan', 'LIKE', $search . '%')
        ->limit(10)
        ->get();

        return response()->json($result);
    }
}
