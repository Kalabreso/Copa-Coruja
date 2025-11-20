<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partidas', function (Blueprint $table) {
            $table->id();
            $table->timestamp('data_hora');
            $table->string('local', 100);
            $table->string('fase', 50);
            $table->boolean('finalizado')->default(false);
            $table->foreignId('campeonato_id')->constrained('campeonatos')->onDelete('cascade');
            $table->foreignId('equipe_a_id')->constrained('times');
            $table->foreignId('equipe_b_id')->constrained('times');
            $table->timestamps();
            $table->unique(['campeonato_id', 'equipe_a_id', 'equipe_b_id', 'data_hora']);
            $table->unique(['campeonato_id', 'equipe_b_id', 'equipe_a_id', 'data_hora']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partidas');
    }
};