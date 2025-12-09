<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ebook;
use App\Models\Audiobook;
use App\Models\Obra;
use App\Models\Capitulo;
use App\Models\AudiobookCapitulo;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        // Ebooks
        $ebook1 = Ebook::updateOrCreate(
            ['titulo' => 'A História da Arte'],
            [
                'autor' => 'E.H. Gombrich',
                'capa' => 'https://images.unsplash.com/photo-1541367777708-7905fe3296c0?w=400',
                'descricao' => 'Uma das introduções mais famosas e populares sobre artes visuais.',
                'arquivo_epub' => 'historia-arte.epub',
                'categoria' => 'Arte',
                'paginas' => 688,
                'ano_publicacao' => 1950,
                'status' => 'ativo',
            ]
        );
        
        $ebook2 = Ebook::updateOrCreate(
            ['titulo' => 'O Mundo da Arte'],
            [
                'autor' => 'Marcel Duchamp',
                'capa' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400',
                'descricao' => 'Uma viagem fascinante pelo universo das artes plásticas.',
                'arquivo_epub' => 'mundo-arte.epub',
                'categoria' => 'Arte',
                'paginas' => 450,
                'ano_publicacao' => 1965,
                'status' => 'ativo',
            ]
        );
        
        $ebook3 = Ebook::updateOrCreate(
            ['titulo' => 'Renascimento Italiano'],
            [
                'autor' => 'Giorgio Vasari',
                'capa' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?w=400',
                'descricao' => 'Estudo aprofundado sobre o período do Renascimento na Itália.',
                'arquivo_epub' => 'renascimento.epub',
                'categoria' => 'História',
                'paginas' => 520,
                'ano_publicacao' => 2000,
                'status' => 'ativo',
            ]
        );
        
        $ebook4 = Ebook::updateOrCreate(
            ['titulo' => 'Arte Moderna'],
            [
                'autor' => 'Clement Greenberg',
                'capa' => 'https://images.unsplash.com/photo-1547826039-bfc35e0f1ea8?w=400',
                'descricao' => 'Análise crítica dos movimentos artísticos modernos.',
                'arquivo_epub' => 'arte-moderna.epub',
                'categoria' => 'Arte',
                'paginas' => 380,
                'ano_publicacao' => 1960,
                'status' => 'ativo',
            ]
        );

        // Capítulos para Ebooks
        $capitulosTitulos = ['Introdução', 'Arte Primitiva', 'Egito Antigo', 'Grécia Clássica', 'Roma Imperial', 'Arte Medieval', 'Renascimento', 'Barroco', 'Rococó', 'Neoclassicismo', 'Romantismo', 'Impressionismo'];
        for ($i = 1; $i <= 12; $i++) {
            Capitulo::updateOrCreate(
                ['ebook_id' => $ebook1->id, 'numero' => $i],
                [
                    'titulo' => $capitulosTitulos[$i-1],
                    'paginas' => rand(30, 60),
                ]
            );
        }

        // Audiobooks
        $audiobook1 = Audiobook::updateOrCreate(
            ['titulo' => 'O Poder da Arte'],
            [
                'autor' => 'Simon Schama',
                'narrador' => 'Roberto Carlos',
                'capa' => 'https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=400',
                'descricao' => 'Uma viagem fascinante pelo poder transformador da arte.',
                'arquivo_audio' => 'poder-arte.mp3',
                'duracao' => '08:30:00',
                'duracao_segundos' => 30600,
                'categoria' => 'Arte',
                'status' => 'ativo',
            ]
        );
        
        $audiobook2 = Audiobook::updateOrCreate(
            ['titulo' => 'Vidas dos Artistas'],
            [
                'autor' => 'Giorgio Vasari',
                'narrador' => 'José de Abreu',
                'capa' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=400',
                'descricao' => 'Biografias dos maiores artistas do Renascimento italiano.',
                'arquivo_audio' => 'vidas-artistas.mp3',
                'duracao' => '06:45:00',
                'duracao_segundos' => 24300,
                'categoria' => 'Biografia',
                'status' => 'ativo',
            ]
        );
        
        $audiobook3 = Audiobook::updateOrCreate(
            ['titulo' => 'Arte Brasileira'],
            [
                'autor' => 'Emanoel Araújo',
                'narrador' => 'Lázaro Ramos',
                'capa' => 'https://images.unsplash.com/photo-1561214115-f2f134cc4912?w=400',
                'descricao' => 'Uma jornada pela rica história da arte brasileira.',
                'arquivo_audio' => 'arte-brasileira.mp3',
                'duracao' => '05:20:00',
                'duracao_segundos' => 19200,
                'categoria' => 'Arte',
                'status' => 'ativo',
            ]
        );

        // Capítulos de Audiobooks
        for ($i = 1; $i <= 8; $i++) {
            AudiobookCapitulo::updateOrCreate(
                ['audiobook_id' => $audiobook1->id, 'numero' => $i],
                [
                    'titulo' => "Capítulo $i",
                    'arquivo_audio' => "cap$i.mp3",
                    'duracao' => '01:00:00',
                    'inicio_segundos' => ($i - 1) * 3600,
                ]
            );
        }

        // Obras de Arte (sem ano no updateOrCreate para evitar problemas com YEAR < 1901)
        $obras = [
            ['titulo' => 'Mona Lisa', 'artista' => 'Leonardo da Vinci', 'tecnica' => 'Óleo sobre madeira', 'imagem' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/ec/Mona_Lisa%2C_by_Leonardo_da_Vinci%2C_from_C2RMF_retouched.jpg/800px-Mona_Lisa%2C_by_Leonardo_da_Vinci%2C_from_C2RMF_retouched.jpg'],
            ['titulo' => 'A Noite Estrelada', 'artista' => 'Vincent van Gogh', 'tecnica' => 'Óleo sobre tela', 'imagem' => 'https://images.unsplash.com/photo-1541367777708-7905fe3296c0?w=400'],
            ['titulo' => 'O Nascimento de Vênus', 'artista' => 'Sandro Botticelli', 'tecnica' => 'Têmpera sobre tela', 'imagem' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400'],
            ['titulo' => 'A Persistência da Memória', 'artista' => 'Salvador Dalí', 'tecnica' => 'Óleo sobre tela', 'imagem' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?w=400'],
            ['titulo' => 'Abaporu', 'artista' => 'Tarsila do Amaral', 'tecnica' => 'Óleo sobre tela', 'imagem' => 'https://images.unsplash.com/photo-1578321272176-b7bbc0679853?w=400'],
            ['titulo' => 'Guernica', 'artista' => 'Pablo Picasso', 'tecnica' => 'Óleo sobre tela', 'imagem' => 'https://images.unsplash.com/photo-1561214115-f2f134cc4912?w=400'],
        ];

        foreach ($obras as $obraData) {
            Obra::updateOrCreate(
                ['titulo' => $obraData['titulo']],
                array_merge($obraData, [
                    'descricao' => "Uma das obras mais importantes de {$obraData['artista']}.",
                    'status' => 'ativo',
                ])
            );
        }
    }
}
