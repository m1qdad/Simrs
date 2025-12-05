<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsersController extends Controller
{
    protected $salt1;
    protected $salt2;

    public function __construct()
    {
        $this->salt1 = config('app.salt1');
        $this->salt2 = config('app.salt2');
    }

    public function index(Request $request)
    {
        $pegawai = DB::table('pegawai')
        ->select(
            'nik',
            'nama',
            'bidang',
            'stts_aktif'
        )
        ->orderBy('nik', 'DESC')
        ->get();

        foreach ($pegawai as $value) {

            $user = DB::table('user')
            ->select('id_user')
            ->where('id_user', DB::raw("AES_ENCRYPT('$value->nik', '$this->salt1')"))
            ->first();

            if (!empty($user)) {

                $data[] = (object)[
                    'nik' => $value->nik,
                    'nama' => $value->nama,
                    'bidang' => $value->bidang,
                    'status' => $value->stts_aktif,
                ];

            }

        }

        if (!empty($data)) {
            $data['users'] = $data;
        } else {
            $data['users'] = null;
        }

        return view('users.index', $data);
    }

    public function create()
    {
        $data['pegawai'] = Pegawai::where('stts_aktif', 'AKTIF')->get();

        return view('users.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate(['pegawai' => 'required', 'password' => 'required']);

        $cek = DB::table('user')
        ->where('id_user', '=', DB::raw("AES_ENCRYPT('$request->pegawai', '$this->salt1')"))
        ->first();

        if ($cek != null) {

            return redirect()->route('users.create')->with('message', 'No Pegawai Sudah Ada!')->withInput();

        } else {

            DB::table('user')->insert([
                'id_user' => DB::raw("AES_ENCRYPT('$request->pegawai', '$this->salt1')"),
                'password' => DB::raw("AES_ENCRYPT('$request->password', '$this->salt2')"),
            ]);

            return redirect()->route('users.index')->with('message', 'Sukses Menyimpan!');

        }
    }

    public function show(string $id)
    {
        //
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
        DB::table('user')->where('id_user', DB::raw("AES_ENCRYPT('$id', 'nur')"))->delete();

        return redirect()->route('users.index')->with('message', 'Sukses Delete User !');
    }
}
