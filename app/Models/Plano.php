<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plano extends Model
{
    protected $fillable = [
        'nome',
        'preco',
        'descricao',
        'itens',
        'acesso',
        'precisa_frete',
        'status'
    ];

    protected $casts = [
        'itens' => 'array',
        'acesso' => 'array',
        'precisa_frete' => 'boolean',
        'preco' => 'decimal:2',
    ];
}
