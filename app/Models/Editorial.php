<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Editorial extends Model
{
    protected $table = 'editoriales';
    protected $fillable = ['nombre', 'pais'];

    public function revistas()
    {
        return $this->hasMany(Revista::class);
    }
}