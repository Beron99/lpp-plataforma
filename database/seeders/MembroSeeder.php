<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Membro;
use App\Models\Plano;

class MembroSeeder extends Seeder
{
    public function run(): void
    {
        // Certificar que existe um plano
        $plano = Plano::first();
        if (!$plano) {
            $this->call(PlanoSeeder::class);
            $plano = Plano::first();
        }

        // Membro Teste
        Membro::create([
            'nome' => 'Membro Teste',
            'email' => 'membro@teste.com',
            'senha' => Hash::make('12345678'), // Usando Hash::make manual pois o auth padrão espera hash
            'telefone' => '(11) 99999-9999',
            'plano_id' => $plano->id,
            'status' => 'ativo',
            'data_compra' => now(),
        ]);
        
        // Membro 2
         Membro::create([
            'nome' => 'João Silva',
            'email' => 'joao@email.com',
            'senha' => Hash::make('senha123'),
            'telefone' => '(11) 98888-8888',
            'plano_id' => $plano->id,
            'status' => 'ativo',
            'data_compra' => now(),
        ]);
    }
}
