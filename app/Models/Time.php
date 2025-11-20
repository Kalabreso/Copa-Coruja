<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Time extends Model
{
    use HasFactory;

    protected $table = 'times';

    protected $fillable = [
        'nome', 
    ];
    public function campeonatos(): HasMany
    {
        return $this->hasMany(TimeCampeonato::class);
    }
    public function jogadores()
    {
        return $this->hasMany(Jogador::class, 'time_id', 'id');
    }
    public function partidasMandante(): HasMany
    {
        return $this->hasMany(Partida::class, 'equipe_a_id');
    }
    public function partidasVisitante(): HasMany
    {
        return $this->hasMany(Partida::class, 'equipe_b_id');
    }
}