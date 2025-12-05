<?php

namespace App\Http\Controllers;

use App\Models\DiagnosaPasien;
use App\Models\Dokter;
use App\Models\KonsultasiMedik;
use App\Models\MetodeRacik;
use App\Models\PemeriksaanRalan;
use App\Models\PemeriksaanRanap;
use App\Models\PeriksaLab;
use App\Models\PermintaanLab;
use App\Models\PermintaanRadiologi;
use App\Models\ProsedurPasien;
use App\Models\RawatInapDokter;
use App\Models\RawatJalanDokter;
use App\Models\Registrasi;
use App\Models\ResepObat;
use App\Models\RujukanInternalPoli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PasienRalanController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->tanggal;

        if (!isset($tanggal)) {
            $tanggal = date('Y-m-d');
        }

        $pasien_rujukan_internal = RujukanInternalPoli::select(
            'reg_periksa.no_rawat',
            'reg_periksa.no_rkm_medis',
            'pasien.nm_pasien',
            'dokter.nm_dokter as dokter_perujuk',
            'poliklinik.nm_poli as poli_perujuk'
        )
        ->join('reg_periksa', 'reg_periksa.no_rawat', '=', 'rujukan_internal_poli.no_rawat')
        ->join('pasien', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
        ->join('dokter', 'dokter.kd_dokter', '=', 'reg_periksa.kd_dokter')
        ->join('poliklinik', 'poliklinik.kd_poli', '=', 'reg_periksa.kd_poli')
        ->where(
            [
                'reg_periksa.tgl_registrasi' => $tanggal,
                'rujukan_internal_poli.kd_dokter' => Session('user')->nik,
                'reg_periksa.status_lanjut' => 'Ralan',
            ]
        )
        ->get();

        $arrPasienRujukanInternal = [];
        $arrKonsultasiMedik = [];

        foreach ($pasien_rujukan_internal as $value) {

            $arrKonsultasiMedik = KonsultasiMedik::where(
                [
                    'no_rawat' => $value->no_rawat,
                    'kd_dokter_dikonsuli' => Session('userData')->nik]
            )
            ->count();

            $arrPasienRujukanInternal[] = [
                'no_rawat' => $value->no_rawat,
                'no_rkm_medis' => $value->no_rkm_medis,
                'nm_pasien' => $value->nm_pasien,
                'dokter_perujuk' => $value->dokter_perujuk,
                'poli_perujuk' => $value->poli_perujuk,
                'jumlah_konsul' => $arrKonsultasiMedik,
            ];

        }

        $data['pasien_ralan'] = Registrasi::select(
            'reg_periksa.tgl_registrasi',
            'reg_periksa.no_reg',
            'reg_periksa.no_rawat',
            'reg_periksa.no_rkm_medis',
            'reg_periksa.stts',
            'reg_periksa.status_lanjut',
            'pasien.nip',
            'pasien.nm_pasien',
            'pasien.tgl_lahir',
            'penjab.png_jawab'
        )
        ->join('pasien', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
        ->join('penjab', 'penjab.kd_pj', '=', 'reg_periksa.kd_pj')
        ->where(
            [
                'reg_periksa.tgl_registrasi' => $tanggal,
                'reg_periksa.kd_dokter' => Session('user')->nik,
                'reg_periksa.status_lanjut' => 'Ralan',
            ]
        )
        ->orderBy('reg_periksa.no_reg', 'ASC')
        ->get();

        $data['pasien_rujukan_internal'] = $arrPasienRujukanInternal;
        $data['tanggal'] = $tanggal;

        return view('pasien-ralan.index', $data);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        $id = Crypt::decryptString($id);

        $data['registrasi'] = Registrasi::select(
            'reg_periksa.tgl_registrasi',
            'reg_periksa.no_reg',
            'reg_periksa.no_rawat',
            'reg_periksa.no_rkm_medis',
            'reg_periksa.stts',
            'reg_periksa.status_lanjut',
            'pasien.nip',
            'pasien.nm_pasien',
            'pasien.tgl_lahir',
            'penjab.png_jawab'
        )
        ->join('pasien', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
        ->join('penjab', 'penjab.kd_pj', '=', 'reg_periksa.kd_pj')
        ->where([
            'reg_periksa.no_rawat' => $id,
            'status_lanjut' => 'Ralan',
        ])
        ->first();

        $riwayat = Registrasi::where('no_rkm_medis', $data['registrasi']->no_rkm_medis)
        ->get();

        $arrRiwayat = [];
        $arrTtvRalan = [];
        $arrTtvRanap = [];
        $arrDiagnosa = [];
        $arrProsedur = [];
        $arrRawatJlDokter = [];
        $arrRawatInapDokter = [];
        $arrResepObat = [];
        $arrPermintaanLab = [];

        foreach ($riwayat as $value) {

            $arrRiwayat = Registrasi::select(
                'reg_periksa.no_rawat',
                'nm_dokter',
                'nm_pasien',
                'nm_dokter',
                'reg_periksa.no_rkm_medis',
                'tgl_registrasi',
                'status_lanjut',
                'poliklinik.nm_poli',
                'png_jawab',
            )
            ->join('pasien', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
            ->join('penjab', 'penjab.kd_pj', '=', 'reg_periksa.kd_pj')
            ->join('dokter', 'dokter.kd_dokter', '=', 'reg_periksa.kd_dokter')
            ->join('poliklinik', 'poliklinik.kd_poli', '=', 'reg_periksa.kd_poli')
            ->where('reg_periksa.no_rkm_medis', $data['registrasi']->no_rkm_medis)
            ->orderBy('tgl_registrasi', 'DESC')
            ->get();

        }

        //dd($arrRiwayat);

        foreach ($arrRiwayat as $value) {

            $arrTtvRalan = PemeriksaanRalan::leftjoin('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ralan.nip')
            ->where('no_rawat', $value->no_rawat)
            ->orderBy('tgl_perawatan', 'ASC')
            ->get();

            $arrTtvRanap = PemeriksaanRanap::leftjoin('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ranap.nip')
            ->where('no_rawat', $value->no_rawat)
            ->orderBy('tgl_perawatan', 'ASC')
            ->get();

            $arrDiagnosa = DiagnosaPasien::select('diagnosa_pasien.kd_penyakit', 'nm_penyakit', 'diagnosa_pasien.status as status_lanjut')
            ->leftjoin('penyakit', 'penyakit.kd_penyakit', '=', 'diagnosa_pasien.kd_penyakit')
            ->where('no_rawat', $value->no_rawat)
            ->get();

            $arrProsedur = ProsedurPasien::select('prosedur_pasien.kode', 'deskripsi_panjang', 'prosedur_pasien.status as status_lanjut')
            ->join('icd9', 'icd9.kode', '=', 'prosedur_pasien.kode')
            ->where('no_rawat', $value->no_rawat)
            ->get();

            $arrRawatJlDokter = RawatJalanDokter::select('rawat_jl_dr.tgl_perawatan', 'rawat_jl_dr.kd_jenis_prw', 'nm_perawatan', 'biaya_rawat', 'nm_dokter')
            ->join('jns_perawatan', 'jns_perawatan.kd_jenis_prw', '=', 'rawat_jl_dr.kd_jenis_prw')
            ->join('dokter', 'dokter.kd_dokter', '=', 'rawat_jl_dr.kd_dokter')
            ->where('no_rawat', $value->no_rawat)
            ->get();

            $arrRawatInapDokter = RawatInapDokter::select('rawat_inap_dr.tgl_perawatan', 'rawat_inap_dr.kd_jenis_prw', 'nm_perawatan', 'biaya_rawat', 'nm_dokter')
            ->join('jns_perawatan_inap', 'jns_perawatan_inap.kd_jenis_prw', '=', 'rawat_inap_dr.kd_jenis_prw')
            ->join('dokter', 'dokter.kd_dokter', '=', 'rawat_inap_dr.kd_dokter')
            ->where('no_rawat', $value->no_rawat)
            ->get();

            $arrResepObat = ResepObat::select('resep_dokter.no_resep', 'nama_brng', 'jml', 'aturan_pakai')
            ->join('resep_dokter', 'resep_dokter.no_resep', '=', 'resep_obat.no_resep')
            ->join('databarang', 'databarang.kode_brng', '=', 'resep_dokter.kode_brng')
            ->where('no_rawat', $value->no_rawat)
            ->get();

            $arrPermintaanLab = PermintaanLab::select('permintaan_lab.noorder', 'permintaan_pemeriksaan_lab.kd_jenis_prw', 'nm_perawatan')
            ->join('permintaan_pemeriksaan_lab', 'permintaan_pemeriksaan_lab.noorder', '=', 'permintaan_lab.noorder')
            ->join('jns_perawatan_lab', 'jns_perawatan_lab.kd_jenis_prw', '=', 'permintaan_pemeriksaan_lab.kd_jenis_prw')
            ->where('no_rawat', $value->no_rawat)
            ->get();

            $dataRiwayat[] = [
                'no_rawat' => $value->no_rawat,
                'nm_dokter' => $value->nm_dokter,
                'nm_pasien' => $value->nm_pasien,
                'no_rkm_medis' => $value->no_rkm_medis,
                'tgl_registrasi' => $value->tgl_registrasi,
                'status_lanjut' => $value->status_lanjut,
                'nm_poli' => $value->nm_poli,
                'png_jawab' => $value->png_jawab,
                'ttv_ralan' => $arrTtvRalan,
                'ttv_ranap' => $arrTtvRanap,
                'diagnosa' => $arrDiagnosa,
                'prosedur' => $arrProsedur,
                'perawatan_dokter' => $arrRawatJlDokter,
                'perawatan_dokter_inap' => $arrRawatInapDokter,
                'resep_obat' => $arrResepObat,
                'hasil_lab' => $arrPermintaanLab,
            ];

        }
        $data['data_riwayat'] = $dataRiwayat;

        $data['pemeriksaan'] = PemeriksaanRalan::join('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ralan.nip')
        ->where('no_rawat', $id)
        ->get();

        $data['get_pemeriksaan'] = PemeriksaanRalan::join('pegawai', 'pegawai.nik', '=', 'pemeriksaan_ralan.nip')
        ->where('no_rawat', $id)
        ->first();

        $data['diagnosa'] = DiagnosaPasien::select(
            'diagnosa_pasien.no_rawat',
            'diagnosa_pasien.kd_penyakit',
            'diagnosa_pasien.status as status_diagnosa_pasien',
            'penyakit.nm_penyakit',
            'penyakit.status as status_penyakit'
        )
        ->join('penyakit', 'penyakit.kd_penyakit', '=', 'diagnosa_pasien.kd_penyakit')
        ->where(['no_rawat' => $id, 'diagnosa_pasien.status' => 'Ralan'])
        ->get();

        $data['prosedur'] = ProsedurPasien::join('icd9', 'icd9.kode', '=', 'prosedur_pasien.kode')
        ->where(['no_rawat' => $id, 'prosedur_pasien.status' => 'Ralan'])
        ->get();

        $data['perawatan'] = RawatJalanDokter::join('jns_perawatan', 'jns_perawatan.kd_jenis_prw', '=', 'rawat_jl_dr.kd_jenis_prw')
        ->join('dokter', 'dokter.kd_dokter', '=', 'rawat_jl_dr.kd_dokter')
        ->where('no_rawat', $id)
        ->get();

        //resep dokter
        $resepobat = ResepObat::
        //->join('resep_dokter', 'resep_dokter.no_resep', '=', 'resep_obat.no_resep')
        where(
            [
                'resep_obat.no_rawat' => $id,
                'resep_obat.kd_dokter' => Session('user')->nik,
                'resep_obat.status' => 'ralan',
            ]
        )
        ->get();

        foreach ($resepobat as $dataresepobat) {
            $resepdokter = ResepDokter::join('databarang', 'databarang.kode_brng', '=', 'resep_dokter.kode_brng')
            ->where('no_resep', $dataresepobat->no_resep)
            ->get();

            if (!empty($resepdokter)) {
                $data_resepdokter[] = [
                    'no_resep' => $dataresepobat->no_resep,
                    'no_rawat' => $dataresepobat->no_rawat,
                    'tgl_peresepan' => date('d-m-Y', strtotime($dataresepobat->tgl_peresepan)) . ' ' . $dataresepobat->jam_peresepan,
                    'tgl_penyerahan' => date('d-m-Y', strtotime($dataresepobat->tgl_penyerahan)) . ' ' . $dataresepobat->jam_penyerahan,
                    'resep_dokter' => $resepdokter,
                ];
            }
        }

        if (!empty($data_resepdokter)) {
            $data['resep_dokter'] = $data_resepdokter;
        } else {
            $data['resep_dokter'] = null;
        }

        //resep dokter racik
        $data['metode_racik'] = MetodeRacik::get();

        $data_racikan = ResepObat::join('resep_dokter_racikan', 'resep_dokter_racikan.no_resep', '=', 'resep_obat.no_resep')
        ->join('metode_racik', 'metode_racik.kd_racik', '=', 'resep_dokter_racikan.kd_racik')
        ->where(['no_rawat' => $id, 'resep_obat.status' => 'ralan'])
        ->get();

        foreach ($data_racikan as $value) {
            $obat_racikan = ResepDokterRacikanDetail::join('databarang', 'databarang.kode_brng', '=', 'resep_dokter_racikan_detail.kode_brng')
            ->where(['no_resep' => $value->no_resep, 'no_racik' => $value->no_racik])
            ->get();

            if (!empty($obat_racikan)) {
                $data_racikan_obat[] = [
                    'no_resep' => $value->no_resep,
                    'no_racik' => $value->no_racik,
                    'nama_racik' => $value->nama_racik,
                    'metode_racik' => $value->nm_racik,
                    'jumlah_racik' => $value->jml_dr,
                    'aturan_pakai' => $value->aturan_pakai,
                    'formula_racik' => $value->keterangan,
                    'obat_racik' => $obat_racikan,
                ];

                $data['resep_dokter_racikan'] = $data_racikan_obat;
            } else {
                $data['resep_dokter_racikan'] = '';
            }
        }

        // permintaan laboratorium
        $permintaan_lab = PermintaanLab::where(['no_rawat' => $id, 'status' => 'ralan'])
        ->get();

        foreach ($permintaan_lab as $value) {
            $pemeriksaan_lab = PermintaanPemeriksaanLab::join('jns_perawatan_lab', 'jns_perawatan_lab.kd_jenis_prw', '=', 'permintaan_pemeriksaan_lab.kd_jenis_prw')
            ->where('noorder', $value->noorder)
            ->get();

            if (!empty($pemeriksaan_lab)) {
                $data_pemeriksaan_lab[] = [
                    'noorder' => $value->noorder,
                    'no_rawat' => $value->no_rawat,
                    'tanggal_permintaan' => date('d-m-Y', strtotime($value->tgl_permintaan)) . ' ' . $value->jam_permintaan,
                    'tanggal_sampel' => date('d-m-Y', strtotime($value->tgl_sampel)) . ' ' . $value->jam_sampel,
                    'tanggal_hasil' => date('d-m-Y', strtotime($value->tgl_hasil)) . ' ' . $value->jam_hasil,
                    'informasi' => $value->informasi_tambahan,
                    'diagnosa_klinis' => $value->diagnosa_klinis,
                    'pemeriksaan_lab' => $pemeriksaan_lab,
                ];

                $data['permintaan_lab'] = $data_pemeriksaan_lab;
            } else {
                $data['permintaan_lab'] = '';
            }
        }

        // hasil laboratorium
        $periksa_lab = PeriksaLab::join('petugas', 'petugas.nip', '=', 'periksa_lab.nip')
        ->join('dokter', 'dokter.kd_dokter', '=', 'periksa_lab.kd_dokter')
        ->where('periksa_lab.no_rawat', $id)
        ->get();

        foreach ($periksa_lab as $value) {
            $get_hasil_lab[] = DetailPeriksaLab::select(
                'no_rawat',
                'detail_periksa_lab.kd_jenis_prw',
                'nm_perawatan',
                'detail_periksa_lab.id_template',
                'pemeriksaan',
                'nilai',
                'nilai_rujukan_ld',
                'satuan'
            )
            ->join('jns_perawatan_lab', 'jns_perawatan_lab.kd_jenis_prw', '=', 'detail_periksa_lab.kd_jenis_prw')
            ->join('template_laboratorium', 'template_laboratorium.id_template', '=', 'detail_periksa_lab.id_template')
            ->where([
                'no_rawat' => $value->no_rawat,
                'detail_periksa_lab.kd_jenis_prw' => $value->kd_jenis_prw,
                'tgl_periksa' => $value->tgl_periksa,
                'jam' => $value->jam,
            ])
            ->get();

            $nama_petugas_lab = $value->nama;
            $nama_dokter_lab = $value->nm_dokter;
        }

        if (!empty($get_hasil_lab)) {
            $data['hasil_pemeriksaan_lab'] = $get_hasil_lab;
            $data['nama_petugas_lab'] = $nama_petugas_lab;
            $data['nama_dokter_lab'] = $nama_dokter_lab;
        } else {
            $data['hasil_pemeriksaan_lab'] = '';
        }

        // permintaan radiologi
        $permintaan_rad = PermintaanRadiologi::where(['no_rawat' => $id, 'status' => 'ralan'])
        ->get();

        foreach ($permintaan_rad as $value) {
            $pemeriksaan_rad = PermintaanPemeriksaanRad::join('jns_perawatan_radiologi', 'jns_perawatan_radiologi.kd_jenis_prw', '=', 'permintaan_pemeriksaan_radiologi.kd_jenis_prw')
            ->where('noorder', $value->noorder)
            ->get();

            if (!empty($pemeriksaan_rad)) {
                $data_pemeriksaan_rad[] = [
                    'noorder' => $value->noorder,
                    'no_rawat' => $value->no_rawat,
                    'tanggal_permintaan' => date('d-m-Y', strtotime($value->tgl_permintaan)) . ' ' . $value->jam_permintaan,
                    'tanggal_sampel' => date('d-m-Y', strtotime($value->tgl_sampel)) . ' ' . $value->jam_sampel,
                    'tanggal_hasil' => date('d-m-Y', strtotime($value->tgl_hasil)) . ' ' . $value->jam_hasil,
                    'informasi' => $value->informasi_tambahan,
                    'diagnosa_klinis' => $value->diagnosa_klinis,
                    'pemeriksaan_rad' => $pemeriksaan_rad,
                ];

                $data['permintaan_rad'] = $data_pemeriksaan_rad;
            } else {
                $data['permintaan_rad'] = '';
            }
        }

        // rujuk internal
        $data['rujukan_internal'] = RujukanInternalPoli::select('rujukan_internal_poli.no_rawat', 'dokter.kd_dokter', 'dokter.nm_dokter', 'poliklinik.kd_poli', 'poliklinik.nm_poli')
        ->join('dokter', 'dokter.kd_dokter', '=', 'rujukan_internal_poli.kd_dokter')
        ->join('poliklinik', 'poliklinik.kd_poli', '=', 'rujukan_internal_poli.kd_poli')
        ->where('rujukan_internal_poli.no_rawat', $id)
        ->where('rujukan_internal_poli.kd_dokter', '!=', Session('user')->nik)
        ->get();

        return view('pasien-ralan.show', $data);
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
