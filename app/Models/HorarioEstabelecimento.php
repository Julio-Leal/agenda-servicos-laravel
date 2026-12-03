<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioEstabelecimento extends Model
{
    protected $table = 'horarios_estabelecimento';

    protected $fillable = [
        'dia_semana',
        'aberto',
        'hora_abertura',
        'hora_fechamento',
    ];

    protected function casts(): array
    {
        return [
            'dia_semana' => 'integer',
            'aberto' => 'boolean',
        ];
    }
}
