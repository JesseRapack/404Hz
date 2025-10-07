<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Musica extends Model
{
    protected $fillable = ['album_id', 'nome', 'artista', 'capa', 'favorito'];

    public function album() {
        return $this->belongsTo(Album::class);
    }
}

