<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Campeonato extends Model
{
    use HasFactory;

    protected $table = 'campeonatos';

    protected $fillable = [
        'nome',
        'ano',
        'numero_de_times',
        'descricao',
    ];
    public function times(): HasMany
    {
        return $this->hasMany(TimeCampeonato::class);
    }
    public function partidas()
    {
        return $this->hasMany(Partida::class);
    }

}