<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

    class Album extends Model
{
    protected $fillable = ['nome', 'descricao', 'capa'];

    public function musicas() {
        return $this->hasMany(Musica::class);
    }
}

