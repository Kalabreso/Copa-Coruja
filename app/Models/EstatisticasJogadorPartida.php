<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EstatisticasJogadorPartida extends Model
{
    use HasFactory;

    protected $table = 'estatisticas_jogador_partidas';

    protected $fillable = [
        'jogador_id',
        'partida_id',
        'gols', 
        'cartao_amarelo', 
        'cartao_vermelho', 
    ];
    public function jogador(): BelongsTo
    {
        return $this->belongsTo(Jogador::class);
    }
    public function partida(): BelongsTo
    {
        return $this->belongsTo(Partida::class);
    }
}