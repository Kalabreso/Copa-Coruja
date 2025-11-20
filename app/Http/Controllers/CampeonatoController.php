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

class CampeonatoController extends Controller
{
    public function indexCampeonatos()
    {
        // Traz todos os campeonatos ordenados pelo ano mais recente
        $campeonatos = Campeonato::orderBy('ano', 'desc')->get();
        return view('campeonatos', [
            'campeonatos' => $campeonatos
        ]);
    }

    /**
     * Salva um novo campeonato no banco de dados. (SIMPLIFICADA)
     */
    public function storeCampeonato(Request $request)
    {
        // Validação estrita dos campos
        $validated = $request->validate([
            'nome' => 'required|string|max:100|unique:campeonatos,nome',
            'ano' => 'required|integer|digits:4',
            'numero_de_times' => 'required|integer|min:2|max:65535',
            'descricao' => 'nullable|string|max:1000',
        ]);

        // Criação direta usando o array validado
        Campeonato::create($validated);
        
        return redirect()->route('gerenciamento.campeonatos')->with('success', 'Campeonato cadastrado com sucesso!');
    }
}
