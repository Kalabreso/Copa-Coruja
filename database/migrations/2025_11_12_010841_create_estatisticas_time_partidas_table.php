<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estatisticas_time_partidass', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partida_id')->constrained('partidas')->onDelete('cascade');
            $table->foreignId('equipe_id')->constrained('times')->onDelete('cascade'); 
            $table->unsignedTinyInteger('gols')->default(0);
            $table->unsignedTinyInteger('cartoes_amarelos')->default(0);
            $table->unsignedTinyInteger('cartoes_vermelhos')->default(0);
            $table->timestamps();
            $table->unique(['partida_id', 'equipe_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estatisticas_time_partidas');
    }
};