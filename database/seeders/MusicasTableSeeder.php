<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Musica;

class MusicasTableSeeder extends Seeder
{
    public function run(): void
    {
        $musicas = [
            ['nome' => 'Tudo Vai Dar Certo', 'artista' => 'Natiruts', 'capa' => 'natiruts.jpg'],
            ['nome' => 'Fineshyt', 'artista' => 'Amaarae', 'capa' => 'fineshyt.png'],
            ['nome' => 'Pretty Little Liar', 'artista' => 'Henry Verus', 'capa' => 'pretty.jpg'],
            ['nome' => 'Shine On You Crazy Diamond', 'artista' => 'Pink Floyd', 'capa' => 'pinkfloyd.jpg'],
            ['nome' => 'Save A Prayer', 'artista' => 'Duran Duran', 'capa' => 'saveaprayer.jpg'],
        ];

        foreach ($musicas as $musica) {
            Musica::create($musica);
        }
    }
}
