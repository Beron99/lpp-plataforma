<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Plano;

class PlanoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Plano Premium
        Plano::create([
            'nome' => 'Pacote Premium',
            'preco' => 79.00,
            'descricao' => 'Experiência completa física + digital',
            'itens' => ['livro_fisico', 'ebook', 'audiobook', 'escapulario'],
            'acesso' => ['ebooks', 'audiobooks', 'obras'],
            'precisa_frete' => true,
            'status' => 'ativo'
        ]);

        // Plano Digital
        Plano::create([
            'nome' => 'Pacote Digital',
            'preco' => 45.00,
            'descricao' => 'Acesso completo ao conteúdo digital',
            'itens' => ['ebook', 'audiobook'],
            'acesso' => ['ebooks', 'audiobooks'],
            'precisa_frete' => false,
            'status' => 'ativo'
        ]);
    }
}
