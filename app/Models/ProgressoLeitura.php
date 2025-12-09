<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressoLeitura extends Model
{
    protected $table = 'progresso_leitura';
    protected $guarded = [];
    
    protected $casts = [
        'ultimo_acesso' => 'datetime',
        'percentual' => 'float',
    ];

    public function membro()
    {
        return $this->belongsTo(Membro::class);
    }

    public function ebook()
    {
        return $this->belongsTo(Ebook::class);
    }
}
