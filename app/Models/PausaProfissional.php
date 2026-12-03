<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PausaProfissional extends Model
{
    protected $table = 'pausas_profissionais';

    protected $fillable = [
        'horario_profissional_id',
        'hora_inicio',
        'hora_fim',
    ];

    public function horarioProfissional(): BelongsTo
    {
        return $this->belongsTo(HorarioProfissional::class);
    }
}