<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressoAudio extends Model
{
    protected $table = 'progresso_audio';
    protected $guarded = [];
    
    protected $casts = [
        'ultimo_acesso' => 'datetime',
        'percentual' => 'float',
    ];

    public function membro()
    {
        return $this->belongsTo(Membro::class);
    }

    public function audiobook()
    {
        return $this->belongsTo(Audiobook::class);
    }
}
