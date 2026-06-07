<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Revista extends Model
{
    protected $fillable = ['titulo', 'mes', 'portada', 'editorial_id'];

    public function editorial()
    {
        return $this->belongsTo(Editorial::class);
    }
}