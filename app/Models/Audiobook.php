<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audiobook extends Model
{
    protected $guarded = [];

    public function capitulos()
    {
        return $this->hasMany(AudiobookCapitulo::class)->orderBy('numero');
    }
}
