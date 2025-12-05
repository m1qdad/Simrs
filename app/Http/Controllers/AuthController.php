<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    protected $salt1;
    protected $salt2;

    public function __construct()
    {
        $this->salt1 = config('app.salt1');
        $this->salt2 = config('app.salt2');
    }

    public function index()
    {
        if (Session()->has('user')) {

            return redirect('/dashboard');

        } else {

            return view('login.form');

        }
    }

    public function authenticate(Request $request)
    {
        if (Session()->has('user')) {

            return redirect()->to('/dashboard');

        }

        $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Request()->getMethod() == 'POST') {

            $admin = DB::table('admin')
            ->where([
                ['usere', '=', DB::raw("AES_ENCRYPT('$request->username', '$this->salt1')")],
                ['passworde', '=', DB::raw("AES_ENCRYPT('$request->password', '$this->salt2')")],

            ])
            ->first();

            if ($admin !== null) {

                $user = (object)[
                    'id' => 1,
                    'nik' => 1,
                    'nama' => 'Admin',
                    'no_ktp' => 21710319,
                    'bidang' => 'admin',
                    'stts_aktif' => 'Aktif',
                ];

                $setting = DB::table('setting')->first();

                Session([
                    'user' => $user,
                    'setting' => $setting,
                ]);

                return redirect()->route('dashboard');

            }

            $akses = DB::table('user')
            ->where([
                ['id_user', '=', DB::raw("AES_ENCRYPT('$request->username', '$this->salt1')")],
                ['password', '=', DB::raw("AES_ENCRYPT('$request->password', '$this->salt2')")],
            ])
            ->first();

            if ($akses !== null) {

                $user = DB::table('pegawai')
                ->select(
                    'id',
                    'nik',
                    'nama',
                    'no_ktp',
                    'bidang',
                    'stts_aktif'
                )
                ->where('nik', $request->username)->first();

                $setting = DB::table('setting')->first();

                Session([
                    'user' => $user,
                    'setting' => $setting,
                ]);

                return redirect()->route('dashboard');
            }

            return redirect()->back()
            ->withInput($request->only('username'))
            ->withErrors(['errorlogin' => 'Username atau Password Salah!']);
        }

        abort(405, 'Method Not Allowed');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

}
