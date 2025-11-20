<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class JogadorTimeCampeonato extends Model
{
    use HasFactory;


    protected $table = 'jogador_time_campeonatos';
    protected $fillable = [
        'time_campeonato_id',
        'jogador_id',
    ];
    public function timeCampeonato(): BelongsTo
    {
        return $this->belongsTo(TimeCampeonato::class, 'time_campeonato_id');
    }
    public function jogador(): BelongsTo
    {
        return $this->belongsTo(Jogador::class, 'jogador_id');
    }
}