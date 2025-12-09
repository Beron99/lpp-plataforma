<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Planos
        Schema::create('planos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->decimal('preco', 10, 2);
            $table->text('descricao')->nullable();
            $table->json('itens'); // ['livro_fisico', 'ebook', 'audiobook', 'escapulario']
            $table->json('acesso'); // ['ebooks', 'audiobooks', 'obras']
            $table->boolean('precisa_frete')->default(false);
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->timestamps();
        });

        // 2. Membros
        Schema::create('membros', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email')->unique();
            $table->string('senha');
            $table->string('telefone')->nullable();
            $table->foreignId('plano_id')->constrained('planos');
            $table->enum('status', ['ativo', 'inativo', 'pendente'])->default('pendente');
            $table->timestamp('data_compra')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // 3. Enderecos
        Schema::create('enderecos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membro_id')->constrained('membros')->onDelete('cascade');
            $table->string('cep', 9);
            $table->string('rua');
            $table->string('numero');
            $table->string('complemento')->nullable();
            $table->string('bairro');
            $table->string('cidade');
            $table->string('uf', 2);
            $table->boolean('principal')->default(true);
            $table->timestamps();
        });

        // 4. Pedidos
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membro_id')->constrained('membros');
            $table->foreignId('plano_id')->constrained('planos');
            $table->decimal('valor_produtos', 10, 2);
            $table->decimal('valor_frete', 10, 2)->default(0);
            $table->decimal('valor_total', 10, 2);
            $table->enum('status_pagamento', ['pendente', 'aprovado', 'recusado', 'cancelado', 'estornado'])->default('pendente');
            $table->enum('status_entrega', ['aguardando', 'preparando', 'enviado', 'entregue', 'nao_aplica'])->default('aguardando');
            $table->string('codigo_rastreio')->nullable();
            $table->string('mercadopago_payment_id')->nullable();
            $table->string('mercadopago_preference_id')->nullable();
            $table->json('mercadopago_data')->nullable();
            $table->json('melhor_envio_data')->nullable();
            $table->timestamps();
        });

        // 5. Ebooks
        Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor');
            $table->text('descricao')->nullable();
            $table->string('capa');
            $table->string('arquivo_epub');
            $table->string('arquivo_pdf')->nullable();
            $table->string('categoria');
            $table->integer('paginas')->default(0);
            $table->string('idioma')->default('Português');
            $table->year('ano_publicacao')->nullable();
            $table->string('editora')->nullable();
            $table->string('isbn')->nullable();
            $table->decimal('avaliacao', 2, 1)->default(0);
            $table->integer('total_avaliacoes')->default(0);
            $table->boolean('destaque')->default(false);
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->timestamps();
        });

        // 6. Capitulos
        Schema::create('capitulos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ebook_id')->constrained('ebooks')->onDelete('cascade');
            $table->integer('numero');
            $table->string('titulo');
            $table->integer('paginas')->default(0);
            $table->string('capa')->nullable();
            $table->timestamps();
        });

        // 7. Audiobooks
        Schema::create('audiobooks', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor');
            $table->string('narrador')->nullable();
            $table->text('descricao')->nullable();
            $table->string('capa');
            $table->string('arquivo_audio');
            $table->string('duracao');
            $table->integer('duracao_segundos')->default(0);
            $table->string('categoria');
            $table->decimal('avaliacao', 2, 1)->default(0);
            $table->integer('total_avaliacoes')->default(0);
            $table->boolean('destaque')->default(false);
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->timestamps();
        });

        // 8. Audiobook Capitulos
        Schema::create('audiobook_capitulos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audiobook_id')->constrained('audiobooks')->onDelete('cascade');
            $table->integer('numero');
            $table->string('titulo');
            $table->string('arquivo_audio');
            $table->string('duracao');
            $table->integer('inicio_segundos')->default(0);
            $table->timestamps();
        });

        // 9. Obras
        Schema::create('obras', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('artista');
            $table->year('ano')->nullable();
            $table->string('tecnica')->nullable();
            $table->string('dimensoes')->nullable();
            $table->string('imagem');
            $table->text('descricao')->nullable();
            $table->text('analise')->nullable();
            $table->string('localizacao')->nullable();
            $table->decimal('avaliacao', 2, 1)->default(0);
            $table->boolean('destaque')->default(false);
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->timestamps();
        });

        // 10. Noticias
        Schema::create('noticias', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('resumo')->nullable();
            $table->longText('conteudo');
            $table->string('imagem')->nullable();
            $table->enum('categoria', ['dica', 'noticia', 'curiosidade'])->default('dica');
            $table->boolean('destaque')->default(false);
            $table->enum('status', ['ativo', 'inativo', 'rascunho'])->default('rascunho');
            $table->timestamp('data_publicacao')->nullable();
            $table->timestamps();
        });

        // 11. Progresso Leitura
        Schema::create('progresso_leitura', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membro_id')->constrained('membros')->onDelete('cascade');
            $table->foreignId('ebook_id')->constrained('ebooks')->onDelete('cascade');
            $table->integer('pagina_atual')->default(1);
            $table->integer('capitulo_atual')->default(1);
            $table->decimal('percentual', 5, 2)->default(0);
            $table->string('cfi_atual')->nullable();
            $table->timestamps();
            
            $table->unique(['membro_id', 'ebook_id']);
        });

        // 12. Progresso Audio
        Schema::create('progresso_audio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membro_id')->constrained('membros')->onDelete('cascade');
            $table->foreignId('audiobook_id')->constrained('audiobooks')->onDelete('cascade');
            $table->integer('tempo_atual')->default(0);
            $table->integer('capitulo_atual')->default(1);
            $table->decimal('percentual', 5, 2)->default(0);
            $table->timestamps();
            
            $table->unique(['membro_id', 'audiobook_id']);
        });

        // 13. Anotacoes
        Schema::create('anotacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membro_id')->constrained('membros')->onDelete('cascade');
            $table->foreignId('ebook_id')->constrained('ebooks')->onDelete('cascade');
            $table->string('titulo')->nullable();
            $table->text('conteudo');
            $table->text('texto_selecionado')->nullable();
            $table->string('cfi_range')->nullable();
            $table->string('cor')->default('#FFEB3B');
            $table->enum('tipo', ['highlight', 'note'])->default('highlight');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anotacoes');
        Schema::dropIfExists('progresso_audio');
        Schema::dropIfExists('progresso_leitura');
        Schema::dropIfExists('noticias');
        Schema::dropIfExists('obras');
        Schema::dropIfExists('audiobook_capitulos');
        Schema::dropIfExists('audiobooks');
        Schema::dropIfExists('capitulos');
        Schema::dropIfExists('ebooks');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('enderecos');
        Schema::dropIfExists('membros');
        Schema::dropIfExists('planos');
    }
};
