<?php

namespace App\Http\Controllers;
use Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }
    //memproses data login
    public function login(Request $request){
        $akun = $request->validate(
            [
                'email' => 'required',
                'password' => 'required'
            ]
        );
        //cek ke database apakah email dan password sesuai
        if(auth()->attempt($akun)){
            //buat session untuk menandai user sudah login
            $request->session()->regenerate();
            return redirect()->route('penerimabansoss.index');
        }
        //jika tidak sesuai, tampilkan pesan error
        return back()->withErrors([
            'login_error' => 'email atau password salah'
        ]);
    }
    //proses logout
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
