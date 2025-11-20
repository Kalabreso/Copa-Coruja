<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partidas - Sistema de Gerenciamento Esportivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        /* Estilos base */
        :root {
            --color-primary: #d89b0d; /* Ouro */
            --color-background: #f7f7f7;
            --color-text-dark: #343a40;
        }
        body {
            background-color: var(--color-background);
            padding-top: 20px;
            font-family: Arial, sans-serif;
        }
        .header-title {
            color: var(--color-primary);
            font-weight: bold;
        }
        .section-card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 20px;
        }
        .nav-tabs .nav-link {
            color: var(--color-primary);
            border-color: transparent;
            border-bottom: 3px solid transparent;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            color: var(--color-primary);
            background-color: transparent;
            border-color: transparent;
            border-bottom: 3px solid var(--color-primary);
        }
        .icon-gold {
            color: var(--color-primary);
            margin-right: 5px;
        }
        .section-title {
            color: var(--color-primary);
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .match-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .match-info {
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <h1><i class="fas fa-futbol" style="color: var(--color-primary);"></i> <span class="header-title">SISTEMA DE GERENCIAMENTO ESPORTIVO</span></h1>
        <p class="text-muted">Gerencie o agendamento e resultados das partidas</p>
    </div>

    {{-- Navegação --}}
    <ul class="nav nav-tabs justify-content-center mb-4 border-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.classificacao') }}"><i class="fas fa-trophy icon-gold"></i> Classificação</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.campeonatos') }}"><i class="fas fa-calendar-alt icon-gold"></i> Campeonatos</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.equipes') }}"><i class="fas fa-users icon-gold"></i> Equipes</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ route('gerenciamento.partidas') }}"><i class="fas fa-flag-checkered icon-gold"></i> Partidas</a></li>
        <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-chart-bar icon-gold"></i> Estatísticas</a></li>
    </ul>

    {{-- Bloco de Alertas e Erros --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <h5 class="alert-heading">Erro de Validação!</h5>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Seção de Cadastro de Partida --}}
    <div class="section-card">
        <h4 class="section-title"><i class="fas fa-calendar-plus icon-gold"></i> Agendar Nova Partida</h4>
        
        <form action="{{ route('gerenciamento.partidas.store') }}" method="POST">
            @csrf 
            
            <div class="row">
                {{-- Seleção de Campeonato --}}
                <div class="col-md-6 mb-3">
                    <label for="campeonato_id" class="form-label">Campeonato *</label>
                    <select class="form-select" id="campeonato_id" name="campeonato_id" required>
                        <option value="" selected>Selecionar Campeonato</option>
                        @forelse ($campeonatos as $campeonato)
                            <option value="{{ $campeonato->id }}"
                                {{ old('campeonato_id', $filtroCamp) == $campeonato->id ? 'selected' : '' }}>
                                {{ $campeonato->nome }} ({{ $campeonato->ano }})
                            </option>
                        @empty
                            <option value="" disabled>Nenhum campeonato encontrado</option>
                        @endforelse
                    </select>
                </div>

                {{-- Fase --}}
                <div class="col-md-6 mb-3">
                    <label for="fase" class="form-label">Fase *</label>
                    <input type="text" class="form-control" id="fase" name="fase" placeholder="Ex: Fase de Grupos, Semifinal" value="{{ old('fase') }}" required>
                </div>
            </div>

            <div class="row">
                {{-- Equipe A (Mandante) --}}
                <div class="col-md-6 mb-3">
                    <label for="equipe_a_id" class="form-label">Equipe A (Mandante) *</label>
                    <select class="form-select" id="equipe_a_id" name="equipe_a_id" required>
                        <option value="" selected>Selecionar Time Mandante</option>
                        @foreach ($opcoesEquipes as $time)
                            <option value="{{ $time->time_id }}" {{ old('equipe_a_id') == $time->time_id ? 'selected' : '' }}>
                                {{ $time->time->nome }} (Grupo {{ $time->grupo }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                {{-- Equipe B (Visitante) --}}
                <div class="col-md-6 mb-3">
                    <label for="equipe_b_id" class="form-label">Equipe B (Visitante) *</label>
                    <select class="form-select" id="equipe_b_id" name="equipe_b_id" required>
                        <option value="" selected>Selecionar Time Visitante</option>
                         @foreach ($opcoesEquipes as $time)
                            <option value="{{ $time->time_id }}" {{ old('equipe_b_id') == $time->time_id ? 'selected' : '' }}>
                                {{ $time->time->nome }} (Grupo {{ $time->grupo }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                {{-- Data e Hora --}}
                <div class="col-md-6 mb-3">
                    <label for="data_hora" class="form-label">Data e Hora *</label>
                    <input type="datetime-local" class="form-control" id="data_hora" name="data_hora" value="{{ old('data_hora') }}" required>
                </div>

                {{-- Local --}}
                <div class="col-md-6 mb-4">
                    <label for="local" class="form-label">Local *</label>
                    <input type="text" class="form-control" id="local" name="local" placeholder="Nome do estádio/local" value="{{ old('local') }}" required>
                </div>
            </div>

            <button type="submit" class="btn btn-warning">Agendar Partida</button>
        </form>
    </div>

    {{-- Seção de Listagem e Filtro --}}
    <div class="section-card mb-4">
        <h4 class="section-title"><i class="fas fa-filter icon-gold"></i> Filtrar Partidas por Campeonato</h4>
        <form action="{{ route('gerenciamento.partidas') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="campeonato_select" class="form-label visually-hidden">Selecionar Campeonato</label>
                <select class="form-select" id="campeonato_select" name="campeonato_id" required>
                    @forelse ($campeonatos as $campeonato)
                        <option value="{{ $campeonato->id }}" 
                            {{ $campeonatoAtivoId == $campeonato->id ? 'selected' : '' }}>
                            {{ $campeonato->nome }} ({{ $campeonato->ano }})
                        </option>
                    @empty
                        <option value="" disabled>Nenhum campeonato para listar</option>
                    @endforelse
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </form>
    </div>

    {{-- Lista de Partidas Agendadas --}}
    <div class="section-card">
        <h4 class="section-title"><i class="fas fa-list-alt icon-gold"></i> Partidas Agendadas ({{ $partidas->count() }})</h4>
        
        @forelse ($partidas as $partida)
            <div class="match-item d-flex justify-content-between align-items-center">
                <div>
                    {{-- Placar, Mandante vs Visitante --}}
                   <h5>
                        {{ $partida->equipeA->nome }}

                        {{-- SE A PARTIDA ESTIVER FINALIZADA MOSTRA O PLACAR --}}
                        @if ($partida->finalizado)
                            <strong>
                                {{ $partida->golsEquipeA() }} 
                                <span class="text-muted">x</span> 
                                {{ $partida->golsEquipeB() }}
                            </strong>
                        @else
                            <span class="text-muted">vs</span>
                        @endif

                        {{ $partida->equipeB->nome }}

                        @if ($partida->finalizado)
                            <span class="badge bg-success">Finalizada</span>
                        @else
                            <span class="badge bg-secondary">Agendada</span>
                        @endif
                    </h5>
                    
                    {{-- Detalhes --}}
                    <p class="match-info">
                        <i class="fas fa-trophy"></i> {{ $partida->fase }} | 
                        <i class="fas fa-map-marker-alt"></i> {{ $partida->local }} | 
                        <i class="fas fa-clock"></i> {{ $partida->data_hora->format('d/m/Y H:i') }}
                    </p>
                </div>

                {{-- Botões de Ação --}}
                <div class="d-flex gap-2">
                    {{-- Botão de Registro de Resultados (Simples) --}}
                  <a href="{{ route('gerenciamento.artilharia', $partida->id) }}"class="btn btn-sm btn-outline-warning">
                    <i class="fas fa-clipboard-list"></i>
                </a>
                    {{-- Botão de Edição --}}
                     <button class="btn btn-sm btn-outline-secondary" title="Editar Partida" disabled>
                        <i class="fas fa-edit"></i>
                    </button>
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                Nenhuma partida agendada para o campeonato selecionado.
            </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>