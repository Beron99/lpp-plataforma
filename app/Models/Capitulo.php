<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capitulo extends Model
{
    protected $guarded = [];

    public function ebook()
    {
        return $this->belongsTo(Ebook::class);
    }
}
