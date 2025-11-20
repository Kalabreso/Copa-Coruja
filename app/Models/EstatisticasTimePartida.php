<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EstatisticaTimePartida extends Model
{
    use HasFactory;

    protected $table = 'estatisticas_time_partida';

    protected $fillable = [
        'partida_id',
        'equipe_id',
        'gols',
        'cartoes_amarelos',
        'cartoes_vermelhos',
    ];
    public function partida(): BelongsTo
    {
        return $this->belongsTo(Partida::class);
    }
    public function equipe(): BelongsTo
    {
        return $this->belongsTo(Time::class, 'equipe_id');
    }
}