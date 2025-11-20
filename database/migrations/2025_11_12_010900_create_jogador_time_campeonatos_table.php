<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jogador_time_campeonatos', function (Blueprint $table) { 
            $table->id();
            $table->foreignId('time_campeonato_id')->constrained('time_campeonatos')->onDelete('cascade');
            $table->foreignId('jogador_id')->constrained('jogadores')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['time_campeonato_id', 'jogador_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jogador_time_campeonatos');
    }
};