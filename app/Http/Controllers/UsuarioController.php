<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index() {
        $usuarios = User::query()
            ->orderBy('name')
            ->get();

        return view('usuarios.index', compact('usuarios'));
    }
}
