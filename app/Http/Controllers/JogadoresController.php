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

class JogadoresController extends Controller
{
     public function indexJogadores($campeonatoId)
    {
        // 1. Validação simples se o campeonato existe (Opcional, a rota já garante a FK)
        $campeonato = Campeonato::find($campeonatoId);
        if (!$campeonato) {
            return redirect()->route('gerenciamento.campeonatos')->with('error', 'Campeonato não encontrado.');
        }

        // 2. Busca os times (TimeCampeonato) e seus jogadores no campeonato específico.
        $timesCampeonato = TimeCampeonato::where('campeonato_id', $campeonatoId)
            ->with(['time', 'jogadores']) 
            ->get();
            
        // 3. Estrutura os dados para a view (agrupando jogadores por nome do time)
        $equipesComJogadores = $timesCampeonato->mapWithKeys(function ($tc) {
            return [
                $tc->time->nome => [
                    'id' => $tc->id, 
                    'jogadores' => $tc->jogadores 
                ]
            ];
        });
        $opcoesEquipes = $timesCampeonato->pluck('time.nome', 'id');
        
        // 4. Retorna a view, passando o ID do campeonato para a navegação de volta.
        return view('jogadores', compact('equipesComJogadores', 'opcoesEquipes', 'campeonatoId'));
    }
    
    /**
     * Exibe o perfil do jogador, buscando seu time ATIVO no campeonatoId passado.
     */
    public function showJogador($jogadorId)
    {
        $jogador = Jogador::with('historicoTimes')->findOrFail($jogadorId);

        return view('jogadores.ShowJogador', [
            'jogador' => $jogador,
            'historicoTimes' => $jogador->historicoTimes,
            
        ]);
    }

    
    public function storeJogador(Request $request)
    {
        $validated = $request->validate([
            'nomeJogador' => 'required|string|max:255',
            'equipeJogador' => 'required|exists:time_campeonatos,id', 
            'numeroJogador' => 'nullable|integer|min:1|max:99',
            'posicaoJogador' => 'nullable|string|max:50',
        ]);
        $jogador = Jogador::create([
            'nome' => $validated['nomeJogador'],
            'numero' => $validated['numeroJogador'],
            'posicao' => $validated['posicaoJogador'],
        ]);
        $associacao = JogadorTimeCampeonato::create([ // Capturando a associação
            'jogador_id' => $jogador->id,
            'time_campeonato_id' => $validated['equipeJogador'],
        ]);
        
        // Redireciona para o contexto do campeonato
        $timeCampeonato = TimeCampeonato::find($validated['equipeJogador']);
        $campeonatoId = $timeCampeonato ? $timeCampeonato->campeonato_id : $this->getCampeonatoAtivoId();

        return redirect()->route('gerenciamento.jogadores', ['campeonatoId' => $campeonatoId])
                         ->with('success', 'Jogador cadastrado com sucesso!');
    }
    
    public function destroyJogador($jogadorTimeCampeonatoId)
    {
        $associacao = JogadorTimeCampeonato::findOrFail($jogadorTimeCampeonatoId);
        $jogadorId = $associacao->jogador_id;
        
        $timeCampeonato = TimeCampeonato::find($associacao->time_campeonato_id);
        $campeonatoId = $timeCampeonato ? $timeCampeonato->campeonato_id : $this->getCampeonatoAtivoId();

        $associacao->delete();
        Jogador::destroy($jogadorId);

        return redirect()->route('gerenciamento.jogadores', ['campeonatoId' => $campeonatoId])
                         ->with('success', 'Jogador excluído com sucesso.');
    }
    
    /**
     * Exibe o formulário de edição do jogador, filtrando as opções de equipe.
     */
    public function editJogador($jogadorTimeCampeonatoId)
    {      
        $associacao = JogadorTimeCampeonato::with('jogador', 'timeCampeonato')->findOrFail($jogadorTimeCampeonatoId);
        $campeonatoId = $associacao->timeCampeonato->campeonato_id; // Pega o ID do campeonato da associação

        $opcoesEquipes = DB::table('time_campeonatos')
            ->join('times', 'time_campeonatos.time_id', '=', 'times.id')
            ->where('time_campeonatos.campeonato_id', $campeonatoId)
            ->pluck('times.nome', 'time_campeonatos.id'); 
            
        // Passa o ID do campeonato para o botão de cancelar/retorno
        $campeonato = Campeonato::find($campeonatoId);
        
        return view('Jogadores.EditJogadores', [
            'associacao' => $associacao,
            'jogador' => $associacao->jogador,
            'opcoesEquipes' => $opcoesEquipes,
            'campeonatoId' => $campeonatoId,
            'campeonato' => $campeonato // Para exibir nome na view de edição
        ]);
    }
    
    public function updateJogador(Request $request, $jogadorTimeCampeonatoId)
    {
        $validated = $request->validate([
            'nomeJogador' => 'required|string|max:255',
            'numeroJogador' => 'nullable|integer|min:1|max:99',
            'posicaoJogador' => 'nullable|string|max:50',
            'equipeJogador' => 'required|exists:time_campeonatos,id', 
        ]);
        $associacao = JogadorTimeCampeonato::findOrFail($jogadorTimeCampeonatoId);
        $jogador = Jogador::findOrFail($associacao->jogador_id);
        
        $jogador->update([
            'nome' => $validated['nomeJogador'],
            'numero' => $validated['numeroJogador'],
            'posicao' => $validated['posicaoJogador'],
        ]);
        $associacao->update([
            'time_campeonato_id' => $validated['equipeJogador'],
        ]);
        
        // Redireciona para o contexto do NOVO time (se o jogador foi transferido)
        $timeCampeonato = TimeCampeonato::find($validated['equipeJogador']);
        $campeonatoId = $timeCampeonato ? $timeCampeonato->campeonato_id : $this->getCampeonatoAtivoId();

        return redirect()->route('gerenciamento.jogadores', ['campeonatoId' => $campeonatoId])
                         ->with('success', 'Jogador atualizado com sucesso!');
    }
}
