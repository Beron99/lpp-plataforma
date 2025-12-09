<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AudiobookCapitulo extends Model
{
    protected $guarded = [];

    public function audiobook()
    {
        return $this->belongsTo(Audiobook::class);
    }
}
