<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $guarded = [];

    public function membro()
    {
        return $this->belongsTo(Membro::class);
    }

    public function plano()
    {
        return $this->belongsTo(Plano::class);
    }
}
