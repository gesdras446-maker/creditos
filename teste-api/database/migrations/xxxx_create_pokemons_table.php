<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pokemons', function (Blueprint $table) {
            $table->id();
            $table->integer('numero')->unique();           // Nº da Pokédex
            $table->string('nome', 80);
            $table->string('tipo', 100);                   // ex: "Fogo", "Água/Veneno"
            $table->string('imagem')->nullable();          // URL da imagem
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pokemons');
    }
};