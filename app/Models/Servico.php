<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
