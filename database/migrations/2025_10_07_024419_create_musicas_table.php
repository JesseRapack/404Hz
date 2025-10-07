<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

  public function up(): void
{
    Schema::create('musicas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('album_id')->constrained('albuns')->onDelete('cascade');
        $table->string('nome');
        $table->string('artista');
        $table->string('capa')->nullable();
        $table->boolean('favorito')->default(false);
        $table->timestamps();
    });

}


    public function down(): void
    {
        Schema::dropIfExists('musicas');
    }
};
