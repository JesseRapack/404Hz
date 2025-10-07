<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Album;

class AlbunsTableSeeder extends Seeder
{
    public function run(): void
    {
        Album::create([
            'user_id' => 1,
            'nome' => 'Top 4047Hz',
            'capa' => 'img/Deftones Around The Fur.jpg',
        ]);

        Album::create([
            'user_id' => 1,
            'nome' => 'Hertz Seoul',
            'capa' => 'img/eoeo.jpg',
        ]);

        Album::create([
            'user_id' => 1,
            'nome' => 'Frequência 303',
            'capa' => 'img/psycho boys club.jpg',
        ]);

        Album::create([
            'user_id' => 1,
            'nome' => '(   )',
            'capa' => 'img/willow.jpg',
        ]);

        Album::create([
            'user_id' => 1,
            'nome' => 'Favoritos',
            'capa' => 'img/fav.png',
        ]);

        Album::create([
            'user_id' => 1,
            'nome' => 'Novo Álbum',
            'capa' => 'img/add.png',
        ]);

        Album::create([
            'user_id' => 1,
            'nome' => '10cm',
            'capa' => 'img/10cm.jpg',
        ]);

        Album::create([
            'user_id' => 1,
            'nome' => 'Tchu tchu tic tac',
            'capa' => 'img/mymelo.png',
        ]);

        Album::create([
            'user_id' => 1,
            'nome' => 'Viagem',
            'capa' => 'img/viagem.jpg',
        ]);

        Album::create([
            'user_id' => 1,
            'nome' => '알게뭐야 지금 내가 신나는데',
            'capa' => 'img/soraemon.jpg',
        ]);
    }
}
