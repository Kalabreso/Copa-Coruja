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

class EquipesController extends Controller
{
    public function indexEquipes(Request $request)
    {
        // 1. Busca todos os campeonatos para o seletor (dropdowns)
        $campeonatos = Campeonato::orderBy('ano', 'desc')->get();

        // 2. Define o Campeonato Ativo:
        $campeonatoAtivoId = $request->get('campeonato_id');

        if (!$campeonatoAtivoId && $campeonatos->isNotEmpty()) {
            $campeonatoAtivoId = $campeonatos->first()->id;
        }

        $equipesDoCampeonato = collect();
        
        if ($campeonatoAtivoId) {
            // 3. Consulta Principal: Traz as equipes para o campeonato ativo.
            $equipesDoCampeonato = TimeCampeonato::where('campeonato_id', $campeonatoAtivoId)
                ->with('time') 
                ->orderBy('grupo')
                ->get();
        }
        
        // 4. Variável auxiliar para o dropdown de grupos na view de Cadastro
        $grupos = ['A', 'B', 'C', 'D'];
        
        // 5. Retorna a view com todas as variáveis necessárias.
        return view('Equipes', [
            'equipes' => $equipesDoCampeonato,         // Lista de equipes do campeonato ativo
            'grupos' => $grupos,                       // Lista de grupos
            'campeonatos' => $campeonatos,             // Lista completa de campeonatos para os seletores
            'campeonatoAtivoId' => $campeonatoAtivoId  // ID do campeonato atualmente em exibição
        ]);
    }
    
    /**
     * Cria um novo Time e o associa ao Campeonato selecionado no formulário.
     */
    public function storeEquipe(Request $request)
    {
        $validated = $request->validate([
            'nomeEquipe' => 'required|string|max:30|unique:times,nome',
            'grupoEquipe' => 'required|string|max:1',
            'campeonato_id' => 'required|exists:campeonatos,id', // NOVO CAMPO: Requer o ID do campeonato
        ]);

        $time = Time::create(['nome' => $validated['nomeEquipe']]);   
        
        // Usa o ID do campeonato VALIDADO do formulário
        TimeCampeonato::create([
            'time_id' => $time->id,
            'campeonato_id' => $validated['campeonato_id'], 
            'grupo' => $validated['grupoEquipe'],
        ]);
        
        // Redireciona, mantendo o filtro do campeonato ativo na URL
        return redirect()->route('gerenciamento.equipes', ['campeonato_id' => $validated['campeonato_id']])
                         ->with('success', 'Equipe cadastrada com sucesso!');
    }
    
    /**
     * Exibe o formulário de edição de uma associação TimeCampeonato específica.
     * Não depende mais de $this->campeonatoId.
     */
    public function editEquipe($timeCampeonatoId)
    {
        $associacao = TimeCampeonato::with('time')->findOrFail($timeCampeonatoId);
        $grupos = ['A', 'B', 'C', 'D'];
        
        // Busca as opções de times baseadas no CAMPEONATO DA ASSOCIAÇÃO
        $opcoesEquipes = DB::table('time_campeonatos')
            ->join('times', 'time_campeonatos.time_id', '=', 'times.id')
            ->where('time_campeonatos.campeonato_id', $associacao->campeonato_id) 
            ->pluck('times.nome', 'time_campeonatos.id'); 
        
        // Adicionando o campeonato base da associação à view de edição
        $campeonatoDaAssociacao = Campeonato::find($associacao->campeonato_id);

        return view('equipes.edit', [
            'associacao' => $associacao,
            'time' => $associacao->time, 
            'grupos' => $grupos,
            'opcoesEquipes' => $opcoesEquipes,
            'campeonato' => $campeonatoDaAssociacao // Passando o objeto Campeonato
        ]);
    }
    
    /**
     * Atualiza o Time e a associação TimeCampeonato.
     */
    public function updateEquipe(Request $request, $timeCampeonatoId)
    {
        $validated = $request->validate([
            // Adicionado $timeCampeonatoId para garantir a unicidade, pois o $request->input('time_id') não estava sendo passado
            'nomeEquipe' => 'required|string|max:30|unique:times,nome,' . $request->input('time_id'), 
            'grupoEquipe' => 'required|string|max:1',
        ]);
        $associacao = TimeCampeonato::findOrFail($timeCampeonatoId);
        $time = Time::findOrFail($associacao->time_id);
        
        // 1. Atualiza o Time (nome)
        $time->update(['nome' => $validated['nomeEquipe']]);
        
        // 2. Atualiza a Associação (grupo)
        $associacao->update(['grupo' => $validated['grupoEquipe']]);
        
        // Redireciona, mantendo o filtro do campeonato ativo na URL
        return redirect()->route('gerenciamento.equipes', ['campeonato_id' => $associacao->campeonato_id])
                         ->with('success', 'Equipe atualizada com sucesso!');
    }

}
