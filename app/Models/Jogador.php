<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Jogador extends Model
{
    use HasFactory;

    protected $table = 'jogadores';

    protected $fillable = [
        'nome',
        'numero', 
        'posicao', 
    ];

    public function timesCampeonato(): BelongsToMany
    {
        return $this->belongsToMany(TimeCampeonato::class, 'jogador_time_campeonatos', 'jogador_id', 'time_campeonato_id');
    }
    public function jogadortimesCampeonatoId(): HasMany
    {
        return $this->hasMany(JogadorTimeCampeonato::class, 'jogador_id', 'id');
    }
    public function historicoTimes()
    {
        return $this->hasMany(JogadorTimeCampeonato::class)->with(['timeCampeonato.time', 'timeCampeonato.campeonato'])->orderByDesc('id'); 
    }
    public function totalGols()
    {
        return $this->estatisticas()->sum('gols');
    }

    public function totalAmarelos()
    {
        return $this->estatisticas()->sum('cartao_amarelo');
    }

    public function totalVermelhos()
    {
        return $this->estatisticas()->sum('cartao_vermelho');
    }

    public function estatisticas(): HasMany
    {
        return $this->hasMany(EstatisticasJogadorPartida::class);
    }
}