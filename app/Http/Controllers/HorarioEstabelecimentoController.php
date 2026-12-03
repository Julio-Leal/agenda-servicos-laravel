<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HorarioEstabelecimento;

class HorarioEstabelecimentoController extends Controller
{
    public function index()
    {
        $horarios = HorarioEstabelecimento::orderBy('dia_semana')->get();

        return view('horarios-estabelecimento.index', compact('horarios'));
    }
}
