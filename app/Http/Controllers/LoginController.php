<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session as FacadesSession;
use Session;

class LoginController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect('/products');
        }else{
            return view('login');
        }
    }

    public function actionlogin(Request $request)
    {
        $data = [
            'name' => $request->input('name'),
            'password' => $request->input('password'),
        ];

        if (Auth::Attempt($data)) {
            FacadesSession::flash('success', 'Berhasil Login');
             return response()->json([
                'success' => true,
                'message' => 'Login berhasil'
            ]);
            // return redirect('/products');
        }else{
            FacadesSession::flash('error', 'Email atau Password Salah');
            // return redirect('/login');
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah'
            ]);
        }
    }

    public function actionlogout()  
    {
        Auth::logout();
        return redirect('/');
    }
}