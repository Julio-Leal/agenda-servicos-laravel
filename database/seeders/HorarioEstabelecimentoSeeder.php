<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HorarioEstabelecimento;

class HorarioEstabelecimentoSeeder extends Seeder
{
    public function run(): void
    {
        $dias = [
            0 => 'Domingo',
            1 => 'Segunda-feira',
            2 => 'Terça-feira',
            3 => 'Quarta-feira',
            4 => 'Quinta-feira',
            5 => 'Sexta-feira',
            6 => 'Sábado',
        ];

        foreach ($dias as $numero => $dia) {
            HorarioEstabelecimento::firstOrCreate(
                ['dia_semana' => $numero],
                [
                    'aberto' => $numero !== 0,
                    'hora_abertura' => '08:00',
                    'hora_fechamento' => '20:00',
                ]
            );
        }
    }
}
