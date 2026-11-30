<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;

class ProfissionalTesteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'profissional@agendapro.com'],
            [
                'name' => 'Profissional Teste', 
                'tipo' => 'profissional', 
                'password' => '123456',
            ]
        );
    }
}
