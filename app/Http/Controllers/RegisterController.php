<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Session as FacadesSession;
use Session;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register');
    }
    
    public function actionregister(Request $request)
    {
        $user = User::create([
            'email' => $request->email,
            'name' => $request->username,
            'password' => Hash::make($request->password),
            'active' => 1
        ]);

        FacadesSession::flash('message', 'Register Berhasil. Akun Anda sudah Aktif silahkan Login menggunakan username dan password.');
        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil, silakan login'
        ]);
    }
}