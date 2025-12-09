<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Membro extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'telefone',
        'plano_id',
        'status',
        'data_compra',
    ];

    protected $hidden = [
        'senha',
        'remember_token',
    ];

    protected $casts = [
        'data_compra' => 'datetime',
        'email_verified_at' => 'datetime',
    ];

    public function getAuthPassword()
    {
        return $this->senha;
    }
    
    public function plano()
    {
        return $this->belongsTo(Plano::class);
    }
}
