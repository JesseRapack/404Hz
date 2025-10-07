<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Album;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MusicasTableSeeder::class,
            AlbunsTableSeeder::class,
        ]);

        Album::create([
            'user_id' => 1,
            'title' => 'Favoritos',
            'cover' => 'img/fav.png',
        ]);

        Album::create([
            'user_id' => 1,
            'title' => 'Top 4047Hz 🎧',
            'cover' => 'img/Deftones Around The Fur.jpg',
        ]);
    }
}
