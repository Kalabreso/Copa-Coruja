<?php

namespace App\Http\Controllers;

use App\Models\Time;
use App\Models\Campeonato;
use App\Models\TimeCampeonato;
use App\Models\Jogador;
use App\Models\JogadorTimeCampeonato;
use App\Models\EstatisticasJogadorPartida;
use App\Models\Partida;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PartidaController extends Controller
{
     public function indexPartidas(Request $request)
{
    $filtroCamp = $request->input('campeonato_id');

    $partidas = Partida::with([
        'campeonato',
        'equipeA',    // CORRETO
        'equipeB',    // CORRETO
        'estatisticasJogador.jogador'
    ])
    ->when($filtroCamp, fn($q) => $q->where('campeonato_id', $filtroCamp))
    ->orderBy('campeonato_id')
    ->orderBy('id')
    ->get();

    $campeonatos = Campeonato::orderBy('nome')->get();

    $opcoesEquipes = TimeCampeonato::with('time')
        ->orderBy('grupo')
        ->get();

    return view('Partidas', [
        'partidas' => $partidas,
        'campeonatos' => $campeonatos,
        'filtroCamp' => $filtroCamp,
        'campeonatoAtivoId' => $filtroCamp,
        'opcoesEquipes' => $opcoesEquipes,
    ]);
}

public function storePartida(Request $request)
{
    $validated = $request->validate([
        'campeonato_id' => 'required|exists:campeonatos,id',
        'fase'          => 'required|string',
        'equipe_a_id'   => 'required|exists:time_campeonatos,id',
        'equipe_b_id'   => 'required|exists:time_campeonatos,id',
        'data_hora'     => 'required|date',
        'local'         => 'required|string|max:255',
    ]);

    Partida::create([
        'campeonato_id' => $validated['campeonato_id'],
        'fase'          => $validated['fase'],
        'equipe_a_id'   => $validated['equipe_a_id'],
        'equipe_b_id'   => $validated['equipe_b_id'],
        'data_hora'          => $validated['data_hora'],
        'local'         => $validated['local'],
    ]);

    return back()->with('success', 'Partida cadastrada com sucesso!');
}

}
