<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class LoginController extends Controller
{
    //
    public function index()
    {
        return view('auth.login');
}

    public function handlelogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ],[
            'email.required' => 'email harus diisi',
            'password.required' => 'password harus diisi',
            'email.email' => 'email tidak valid'
        ]);

        if(facadesAuth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'data yang anda masukan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request){
        facadesAuth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    
}