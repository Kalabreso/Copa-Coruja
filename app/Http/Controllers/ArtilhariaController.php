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
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;

class ArtilhariaController extends Controller
{
    public function indexArtilharia($partida_id)
    {
        $partida = Partida::with(['equipeA', 'equipeB'])->findOrFail($partida_id);

        $artilheiros = EstatisticasJogadorPartida::select('jogador_id', DB::raw('SUM(gols) as total_gols'))
            ->with('jogador')
            ->where('partida_id', $partida_id)
            ->groupBy('jogador_id')
            ->orderByDesc('total_gols')
            ->get();

        $totalGols = $artilheiros->sum('total_gols');
        $maiorArtilheiroGols = $artilheiros->first()->total_gols ?? 0;
        $mediaGols = $artilheiros->count() > 0 
            ? round($totalGols / $artilheiros->count(), 1)
            : 0;

        $opcoesJogadores = Jogador::pluck('nome', 'id');

        return view('artilharia', compact(
            'partida',
            'artilheiros',
            'totalGols',
            'maiorArtilheiroGols',
            'mediaGols',
            'opcoesJogadores'
        ));
    }

   public function storeGols(Request $request, $partida_id)
    {
        $validated = $request->validate([
            'jogador_id' => 'required|exists:jogadores,id',
            'numeroGols' => 'required|integer|min:0',
            'cartaoAmarelo' => 'nullable|integer|min:0|max:1',
            'cartaoVermelho' => 'nullable|integer|min:0|max:1',
        ]);

        $registro = EstatisticasJogadorPartida::firstOrNew([
            'jogador_id' => $validated['jogador_id'],
            'partida_id' => $partida_id,
        ]);

        // Soma gols se já existir
        $registro->gols = ($registro->gols ?? 0) + $validated['numeroGols'];

        // Atualiza cartões
        $registro->cartao_amarelo = $validated['cartaoAmarelo'] ?? ($registro->cartao_amarelo ?? 0);
        $registro->cartao_vermelho = $validated['cartaoVermelho'] ?? ($registro->cartao_vermelho ?? 0);

        $registro->save();

        return back()->with('success', 'Estatísticas atualizadas com sucesso!');
    }

}
