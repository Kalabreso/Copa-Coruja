<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estatisticas_jogador_partidas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jogador_id')->constrained('jogadores')->onDelete('cascade');
            $table->foreignId('partida_id')->constrained('partidas')->onDelete('cascade');
            
            $table->unsignedTinyInteger('gols')->default(0);
            $table->unsignedTinyInteger('cartao_amarelo')->default(0);
            $table->unsignedTinyInteger('cartao_vermelho')->default(0);         
            $table->timestamps();
            $table->unique(['jogador_id', 'partida_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estatisticas_jogador_partida');
    }
};