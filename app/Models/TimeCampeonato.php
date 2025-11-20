<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TimeCampeonato extends Model
{
    protected $table = 'time_campeonatos'; 

    protected $fillable = [
        'time_id',
        'campeonato_id',
        'grupo', 
    ];
    public function time(): BelongsTo
    {
        return $this->belongsTo(Time::class);
    }
    public function campeonato(): BelongsTo
    {
        return $this->belongsTo(Campeonato::class);
    }
    public function jogadores(): BelongsToMany
    {
        return $this->belongsToMany(Jogador::class, 'jogador_time_campeonatos', 'time_campeonato_id', 'jogador_id');
    }
}