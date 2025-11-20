<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_campeonatos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('time_id')->constrained('times')->onDelete('cascade');
            $table->foreignId('campeonato_id')->constrained('campeonatos')->onDelete('cascade');
            $table->char('grupo', 1)->nullable(); 
            $table->timestamps();
            $table->unique(['time_id', 'campeonato_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_campeonatos');
    }
};