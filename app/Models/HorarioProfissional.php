<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HorarioProfissional extends Model
{
    protected $table = 'horarios_profissionais';

    protected $fillable = [
        'profissional_id',
        'dia_semana',
        'trabalha',
        'hora_entrada',
        'hora_saida',
    ];

    protected function casts(): array
    {
        return [
            'dia_semana' => 'integer',
            'trabalha' => 'boolean',
        ];
    }

    public function profissional(): BelongsTo
    {
        return $this->belongsTo(Profissional::class);
    }

    public function pausas(): HasMany
    {
        return $this->hasMany(PausaProfissional::class);
    }
}