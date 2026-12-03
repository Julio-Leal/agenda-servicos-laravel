<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class Profissional extends Model
{
    protected $table = 'profissionais';
    protected $fillable = [
        'user_id',
        'telefone',
        'especialidade',
        'ativo',
    ];
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function servicos(): BelongsToMany {
        return $this->belongsToMany(
            Servico::class, 
            'profissional_servico'
        )->withTimestamps();
    }
    
    protected function casts(): array {
        return [
            'ativo' => 'boolean',
        ];
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioProfissional::class);
    }
}
