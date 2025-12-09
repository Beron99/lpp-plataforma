<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ebook extends Model
{
    protected $guarded = [];

    public function capitulos()
    {
        return $this->hasMany(Capitulo::class)->orderBy('numero');
    }
}
