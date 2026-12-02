<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profissional extends Model
{
    protected $table = 'profissionais';
    protected $fillable = ['user_id'];
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
    
}
