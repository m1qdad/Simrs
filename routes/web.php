<?php

use Illuminate\Support\Facades\Route;

//home
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('/');

//authentication
Route::get('/login', [App\Http\Controllers\AuthController::class, 'index'])->name('login');
Route::post('/authenticate', [App\Http\Controllers\AuthController::class, 'authenticate'])->name('authenticate');

//protec custom auth
Route::middleware(['CustomAuth'])->group(function () {

    //dashboard
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    //profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile');

    //logout
    Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

    //search
    Route::get('/search/pegawai', [App\Http\Controllers\SearchController::class, 'pegawai']);
    Route::get('/search/pasien', [App\Http\Controllers\SearchController::class, 'pasien'])->name('search.pasien');
    Route::get('/search/pasienrm', [App\Http\Controllers\SearchController::class, 'pasienrm']);
    Route::get('/search/poliklinik', [App\Http\Controllers\SearchController::class, 'poliklinik']);
    Route::get('/search/dokter', [App\Http\Controllers\SearchController::class, 'dokter']);
    Route::get('/search/penjamin', [App\Http\Controllers\SearchController::class, 'penjamin']);
    Route::get('/search/diagnosa', [App\Http\Controllers\SearchController::class, 'diagnosa']);
    Route::get('/search/prosedur', [App\Http\Controllers\SearchController::class, 'prosedur']);
    Route::get('/search/obat', [App\Http\Controllers\SearchController::class, 'obat']);
    Route::get('/search/perawatan', [App\Http\Controllers\SearchController::class, 'perawatan']);
    Route::get('/search/perawatan-lab', [App\Http\Controllers\SearchController::class, 'perawatanLab']);
    Route::get('/search/kode-satuan', [App\Http\Controllers\SearchController::class, 'kodesatuan']);
    Route::get('/search/jenis-barang', [App\Http\Controllers\JenisBarangController::class,'jenisBarang']);

    //role admin
    Route::middleware(['Role:admin'])->group(function () {
        Route::resources([
            'bidang' => App\Http\Controllers\BidangController::class,
            'pegawai' => App\Http\Controllers\PegawaiController::class,
            'petugas' => App\Http\Controllers\PetugasController::class,
            'dokter' => App\Http\Controllers\DokterController::class,
            'users' => App\Http\Controllers\UsersController::class,
            'departemen' => App\Http\Controllers\DepartemenController::class,
            'poliklinik' => App\Http\Controllers\PoliklinikController::class,
            'penjamin' => App\Http\Controllers\PenjaminController::class,
            'spesialis' => App\Http\Controllers\SpesialisController::class,
            'jenis-perawatan-ralan' => App\Http\Controllers\JenisPerawatanRalanController::class,
            'industri-farmasi' => App\Http\Controllers\IndustriFarmasiController::class,
            'kategori-barang' => App\Http\Controllers\KategoriBarangController::class,
            'golongan-barang' => App\Http\Controllers\GolonganBarangController::class,
            'kode-satuan' => App\Http\Controllers\KodesatuanController::class,
            'jenis-barang' => App\Http\Controllers\JenisbarangController::class
        ]);
    });

    // role administrasi
    Route::middleware(['Role:administrasi'])->group(function () {
        Route::resources([
            'rekam-medis' => App\Http\Controllers\RekamMedisController::class,
            'rawat-jalan' => App\Http\Controllers\RawatJalanController::class,
            'rawat-inap' => App\Http\Controllers\RawatInapController::class,
        ]);
    });

    // role perawat
    Route::middleware(['Role:perawat'])->group(function () {
        Route::resources([
            'pasien-ralan-perawat' => App\Http\Controllers\PasienRalanPerawatController::class,
            'pemeriksaan-ralan-perawat' => App\Http\Controllers\PemeriksaanRalanPerawatController::class,
            'perawatan-ralan-perawat' => App\Http\Controllers\PerawatanRalanPerawatController::class,

            'pasien-ranap-perawat' => App\Http\Controllers\PasienRanapPerawatController::class,
            'pemeriksaan-ranap-perawat' => App\Http\Controllers\PemeriksaanRanapPerawatController::class,
        ]);
    });

    // role dokter
    Route::middleware(['Role:dokter'])->group(function () {
        Route::resources([
            'pasien-ralan' => App\Http\Controllers\PasienRalanController::class,
            'pemeriksaan-ralan' => App\Http\Controllers\PemeriksaanRalanController::class,
            'diagnosa-pasien' => App\Http\Controllers\DiagnosaPasienController::class,
            'prosedur-pasien' => App\Http\Controllers\ProsedurPasienController::class,
            'perawatan-ralan' => App\Http\Controllers\PerawatanRalanController::class,

            'permintaan-lab' => App\Http\Controllers\PermintaanLabController::class,
            'permintaan-rad' => App\Http\Controllers\PermintaanRadController::class,
            'pemeriksaan-ranap' => App\Http\Controllers\PemeriksaanRanapController::class,
            'resep-dokter-ralan' => App\Http\Controllers\ResepDokterRalanController::class,
        ]);
    });

});
