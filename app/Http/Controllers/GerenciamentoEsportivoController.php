<?php

namespace App\Http\Controllers;

use App\Models\Time;
use App\Models\Campeonato;
use App\Models\TimeCampeonato;
use App\Models\Jogador;
use App\Models\JogadorTimeCampeonato;
use App\Models\EstatisticasJogadorPartida;
use App\Models\Partida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class GerenciamentoEsportivoController extends Controller
{
    public function indexClassificacao()
    {    
        return view('classificacao');
    }
}