<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servico extends Model
{
    protected $table = 'servicos';
    protected $fillable = [
        'nome', 
        'descricao', 
        'duracao', 
        'preco', 
        'ativo', 
    ];

    protected function casts(): array {
        return [
            'duracao' => 'integer', 
            'preco' => 'decimal:2', 
            'ativo' => 'boolean', 
        ];
    }

    public function profissionais(): BelongsToMany {
        return $this->belongsToMany(
            Profissional::class, 
            'profissional_servico'
        )->withTimestamps();
    }
}
