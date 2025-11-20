<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogadores - Sistema de Gerenciamento Esportivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <style>
        /* Estilos base (reutilizados) */
        body {
            background-color: #f7f7f7;
            padding-top: 20px;
            font-family: Arial, sans-serif;
        }
        /* ... (Restante dos estilos) ... */
        .header-title {
            color: #d89b0d; /* Cor Ouro */
            font-weight: bold;
        }
        .section-card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 20px;
            margin-bottom: 20px;
        }
        .section-title {
            color: #d89b0d;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .icon-gold {
            color: #d89b0d;
            margin-right: 5px;
        }
        
        /* Estilos específicos da lista de jogadores */
        .player-list-header {
            color: #343a40; 
            font-weight: bold;
            text-transform: uppercase;
        }
        .player-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .player-item:last-child {
            border-bottom: none;
        }
        .action-icon {
            color: #6c757d;
            cursor: pointer;
            margin-left: 10px;
        }
        .player-name-link {
            color: inherit;
            text-decoration: none; 
            font-weight: normal;
        }
        .player-name-link:hover {
            color: #d89b0d;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <h1><i class="fas fa-futbol" style="color: #d89b0d;"></i> <span class="header-title">SISTEMA DE GERENCIAMENTO ESPORTIVO</span></h1>
        <p class="text-muted">Gerencie jogadores para o Campeonato ID: **{{ $campeonatoId ?? 'N/A' }}**</p>
    </div>


  {{-- Navegação --}}
    <ul class="nav nav-tabs justify-content-center mb-4 border-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.classificacao') }}"><i class="fas fa-trophy icon-gold"></i> Classificação</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.campeonatos') }}"><i class="fas fa-calendar-alt icon-gold"></i> Campeonatos</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.equipes') }}"><i class="fas fa-users icon-gold"></i> Equipes</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ route('gerenciamento.partidas') }}"><i class="fas fa-flag-checkered icon-gold"></i> Partidas</a></li>
        <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-chart-bar icon-gold"></i> Estatísticas</a></li>
    </ul>

    {{-- Bloco de Alertas e Erros (A ser inserido aqui, se não estiver já no layout principal) --}}

    <div class="section-card">
        <h4 class="section-title"><i class="fas fa-plus icon-gold"></i> Cadastrar Novo Jogador</h4>
        
        @if ($opcoesEquipes->isEmpty())
            <div class="alert alert-warning">
                Não há equipes cadastradas neste campeonato. Cadastre equipes primeiro na seção "Equipes".
            </div>
        @endif

        <form action="{{ route('gerenciamento.jogadores.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="nomeJogador" class="form-label">Nome do Jogador *</label>
                <input type="text" class="form-control" id="nomeJogador" name="nomeJogador" placeholder="Nome completo" required>
            </div>
            
            <div class="mb-3">
                <label for="numeroJogador" class="form-label">Número da Camisa</label>
                <input type="number" class="form-control" id="numeroJogador" name="numeroJogador" placeholder="Ex: 10" min="1" max="99">
            </div>

            <div class="mb-3">
                <label for="posicaoJogador" class="form-label">Posição</label>
                <input type="text" class="form-control" id="posicaoJogador" name="posicaoJogador" placeholder="Ex: Atacante, Goleiro">
            </div>

            <div class="mb-4">
                <label for="equipeJogador" class="form-label">Equipe *</label>
                <select class="form-select" id="equipeJogador" name="equipeJogador" required @if($opcoesEquipes->isEmpty()) disabled @endif>
                    <option value="" selected>Selecionar equipe</option>
                    @foreach ($opcoesEquipes as $timeCampeonatoId => $nomeTime)
                        <option value="{{ $timeCampeonatoId }}">{{ $nomeTime }}</option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-warning" @if($opcoesEquipes->isEmpty()) disabled @endif>Cadastrar Jogador</button>
        </form>
    </div>

    @foreach ($equipesComJogadores as $nomeTeam => $dadosEquipe)
        <div class="section-card">
            <h4 class="section-title"><i class="fas fa-user-friends icon-gold"></i> {{ $nomeTeam }} ({{ $dadosEquipe['jogadores']->count() }} jogadores)</h4>
            
            <div class="row player-list-header mb-2">
                <div class="col-6">NOME</div>
                <div class="col-3">POSIÇÃO</div>
                <div class="col-1 text-center">Nº</div>
                <div class="col-2 text-end">AÇÕES</div>
            </div>
            
            @forelse ($dadosEquipe['jogadores'] as $jogador)
                <div class="player-item">
                    
                    <div class="col-6">
                        <div class="col-6">
                        {{-- O link SHOW deve ser corrigido se quisermos que ele saiba o campeonato, mas a rota atual só recebe $jogadorId --}}
                        <a href="{{ route('gerenciamento.jogadores.show', ['jogadorId' => $jogador->id]) }}" class="player-name-link" title="Ver Detalhes">
                            {{ $jogador->nome }}
                        </a>
                    </div>
                    </div>
                    
                    <div class="col-3 text-truncate">{{ $jogador->posicao ?? 'N/A' }}</div>
                    
                    <div class="col-1 text-center">{{ $jogador->numero ?? '-' }}</div>

                    <div class="col-2 text-end">             
                        <a href="{{ route('gerenciamento.jogadores.edit', ['jogadorTimeCampeonatoId' => optional($jogador->jogadortimesCampeonatoId()->first())->id]) }}" title="Editar">
                            <i class="fas fa-edit action-icon"></i>
                        </a>
                        <form action="{{ route('gerenciamento.jogadores.destroy', ['jogadorTimeCampeonatoId' => optional($jogador->jogadortimesCampeonatoId()->first())->id]) }}" 
                            method="POST" 
                            style="display:inline;" 
                            onsubmit="return confirm('ATENÇÃO: Deseja realmente excluir o jogador {{ $jogador->nome }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; padding: 0; color: inherit; cursor: pointer;">
                                <i class="fas fa-trash-alt action-icon" style="color: #dc3545;" title="Excluir"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="player-item">
                    <div class="col-12 text-muted">Nenhum jogador associado a esta equipe.</div>
                </div>
            @endforelse
            
        </div>
    @endforeach

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>