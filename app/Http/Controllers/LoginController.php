<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index() {
        return view('auth.login');  
    }

    public function autenticar(Request $request) {
        $dados = $request->validate([
            'email' => 'required|email', 
            'senha' => 'required|string',
        ]);

        $credenciais = [
            'email' => $dados['email'], 
            'password' => $dados['senha'],
        ];

        if (Auth::attempt($credenciais)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
        
        return back()->withErrors([
            'email' => 'E-mail ou senha incorretos.',
        ])->onlyInput('email');
    }

    public function sair(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
