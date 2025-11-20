<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partida extends Model
{
    use HasFactory;

    protected $table = 'partidas';

    protected $fillable = [
        'data_hora',
        'local',
        'fase',
        'finalizado',
        'campeonato_id',
        'equipe_a_id',
        'equipe_b_id',
    ];

    protected $casts = [
        'finalizado' => 'boolean',
        'data_hora' => 'datetime',
    ];

    public function campeonato(): BelongsTo
    {
        return $this->belongsTo(Campeonato::class);
    }
    public function equipeA(): BelongsTo
    {
        return $this->belongsTo(Time::class, 'equipe_a_id');
    }

    public function equipeB(): BelongsTo
    {
        return $this->belongsTo(Time::class, 'equipe_b_id');
    }
    public function timeA()
    {
        return $this->equipeA();
    }
    public function timeB()
    {
        return $this->equipeB();
    }

    public function estatisticasTime(): HasMany
    {
        return $this->hasMany(EstatisticasTimePartida::class);
    }

    public function estatisticasJogador(): HasMany
    {
        return $this->hasMany(EstatisticasJogadorPartida::class);
    }

    public function golsEquipeA(): int
    {
        return $this->estatisticasTime()
            ->where('equipe_id', $this->equipe_a_id)
            ->value('gols') ?? 0;
    }

    public function golsEquipeB(): int
    {
        return $this->estatisticasTime()
            ->where('equipe_id', $this->equipe_b_id)
            ->value('gols') ?? 0;
    }
}
