<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipes - Sistema de Gerenciamento Esportivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        /* Estilos base (reutilizados) */
        body {
            background-color: #f7f7f7;
            padding-top: 20px;
            font-family: Arial, sans-serif;
        }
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
        .nav-tabs .nav-link {
            color: #d89b0d;
            border-color: transparent;
            border-bottom: 3px solid transparent;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            color: #d89b0d;
            background-color: transparent;
            border-color: transparent;
            border-bottom: 3px solid #d89b0d;
        }
        .icon-gold {
            color: #d89b0d;
            margin-right: 5px;
        }
        .section-title {
            color: #d89b0d;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        /* Estilos específicos da lista de equipes */
        .team-list-header-icon {
            color: #d89b0d;
            margin-right: 5px;
        }
        .team-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .team-item:last-child {
            border-bottom: none;
        }
        /* Corrigido: Estilo do ícone de edição será substituído pelo btn-outline-secondary */
        .action-icon-edit { 
            color: #6c757d;
            cursor: pointer;
            font-size: 1.1rem;
        }
        .team-name-group {
            display: flex;
            gap: 10px;
            font-size: 1rem;
        }
        .team-group-label {
            font-weight: bold;
            color: #343a40;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <h1><i class="fas fa-futbol" style="color: #d89b0d;"></i> <span class="header-title">SISTEMA DE GERENCIAMENTO ESPORTIVO</span></h1>
        <p class="text-muted">Gerencie campeonatos, equipes e jogadores</p>
    </div>

 {{-- Navegação --}}
    <ul class="nav nav-tabs justify-content-center mb-4 border-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.classificacao') }}"><i class="fas fa-trophy icon-gold"></i> Classificação</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.campeonatos') }}"><i class="fas fa-calendar-alt icon-gold"></i> Campeonatos</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ route('gerenciamento.equipes') }}"><i class="fas fa-users icon-gold"></i> Equipes</a></li>
        <li class="nav-item"><a class="nav-link " href="{{ route('gerenciamento.partidas') }}"><i class="fas fa-flag-checkered icon-gold"></i> Partidas</a></li>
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

    {{-- Seção de Cadastro --}}
    <div class="section-card">
        <h4 class="section-title"><i class="fas fa-plus icon-gold"></i> Cadastrar Nova Equipe</h4>
        
        <form action="{{ route('gerenciamento.equipes.store') }}" method="POST">
            @csrf 
            
            {{-- Seleção de Campeonato --}}
            <div class="mb-3">
                <label for="campeonato_id" class="form-label">Campeonato *</label>
                <select class="form-select" id="campeonato_id" name="campeonato_id" required>
                    <option value="" selected>Selecionar Campeonato</option>
                    @forelse ($campeonatos as $campeonato)
                        <option value="{{ $campeonato->id }}"
                            {{ old('campeonato_id', $campeonatoAtivoId) == $campeonato->id ? 'selected' : '' }}>
                            {{ $campeonato->nome }} ({{ $campeonato->ano }})
                        </option>
                    @empty
                        <option value="" disabled>Nenhum campeonato encontrado</option>
                    @endforelse
                </select>
            </div>

            <div class="mb-3">
                <label for="nomeEquipe" class="form-label">Nome da Equipe *</label>
                <input type="text" class="form-control" id="nomeEquipe" name="nomeEquipe" placeholder="Nome da equipe" required>
            </div>
            
            <div class="mb-4">
                <label for="grupoEquipe" class="form-label">Grupo *</label>
                <select class="form-select" id="grupoEquipe" name="grupoEquipe" required>
                    <option value="" selected>Selecionar grupo</option>
                    @foreach ($grupos as $grupo)
                        <option value="{{ $grupo }}">Grupo {{ $grupo }}</option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-warning">Cadastrar Equipe</button>
        </form>
    </div>

    {{-- Seção de Visualização de Campeonato --}}
    <div class="section-card mb-4">
        <h4 class="section-title"><i class="fas fa-filter icon-gold"></i> Visualizar Equipes por Campeonato</h4>
        <form action="{{ route('gerenciamento.equipes') }}" method="GET" class="row g-3 align-items-end">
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
                <button type="submit" class="btn btn-primary w-100">Filtrar Equipes</button>
            </div>
        </form>
    </div>

    {{-- Seção de Equipes Cadastradas (Listagem) --}}
    <div class="section-card">
        <h4 class="section-title">
            <i class="fas fa-users team-list-header-icon"></i> 
            Equipes Cadastradas 
            @if ($campeonatoAtivoId)
                ({{ $equipes->count() }}) no Campeonato ID: {{ $campeonatoAtivoId }}
            @else
                (0)
            @endif
        </h4>
        
        @forelse ($equipes as $equipe)
            <div class="team-item">
                <div class="team-name-group">
                    <span>{{ $equipe->time->nome }}</span> 
                    <span class="team-group-label">Grupo {{ $equipe->grupo }}</span>
                </div>
                
                {{-- AÇÕES: D-FLEX para alinhamento e espaçamento bonito --}}
                <div class="d-flex gap-2">
                    
                    {{-- Botão Gerenciar Jogadores (Principal: Destaque em Ouro) --}}
                    <a href="{{ route('gerenciamento.jogadores', [
                        'campeonatoId' => $campeonatoAtivoId
                    ]) }}" class="btn btn-sm btn-warning" title="Gerenciar Jogadores">
                        <i class="fas fa-user-friends"></i> Jogadores
                    </a>
                    
                    {{-- Botão de Edição (Secundário: Contorno) --}}
                    <a href="{{ route('gerenciamento.equipes.edit', ['timeCampeonatoId' => $equipe->id]) }}" class="btn btn-sm btn-outline-secondary" title="Editar Equipe">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                </div>
            </div>
        @empty
            <div class="team-item">
                <div class="team-name-group">
                    <span>Nenhuma equipe cadastrada para o campeonato selecionado.</span>
                </div>
            </div>
        @endforelse
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>