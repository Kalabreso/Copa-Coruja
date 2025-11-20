<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campeonatos - Sistema de Gerenciamento Esportivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        /* Estilos base (reutilizados das outras telas) */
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
        
        /* Estilos específicos da lista de campeonatos */
        .list-group-item {
            border: none;
            border-left: 5px solid #d89b0d;
            margin-bottom: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: all 0.2s;
        }
        .list-group-item:hover {
            background-color: #fffaf0;
        }
        .list-group-item h5 {
            color: #343a40;
            font-weight: 600;
        }
        .list-group-item p {
            color: #6c757d;
            margin-bottom: 5px;
        }
        .list-group-item-actions {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center mb-4">
        <h1><i class="fas fa-futbol" style="color: #d89b0d;"></i> <span class="header-title">SISTEMA DE GERENCIAMENTO ESPORTIVO</span></h1>
        <p class="text-muted">Gerencie campeonatos, equipes e jogadores</p>
    </div>


    <ul class="nav nav-tabs justify-content-center mb-4 border-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.classificacao') }}"><i class="fas fa-trophy icon-gold"></i> Classificação</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ route('gerenciamento.campeonatos') }}"><i class="fas fa-calendar-alt icon-gold"></i> Campeonatos</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.equipes') }}"><i class="fas fa-users icon-gold"></i> Equipes</a></li>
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
        <h4 class="section-title"><i class="fas fa-plus icon-gold"></i> Cadastrar Novo Campeonato</h4>
        
        <form action="{{ route('gerenciamento.campeonatos.store') }}" method="POST">
            @csrf 
            
            <div class="row">
                {{-- Nome do Campeonato --}}
                <div class="col-md-6 mb-3">
                    <label for="nome" class="form-label">Nome do Campeonato *</label>
                    <input type="text" class="form-control" id="nome" name="nome" placeholder="Ex: Copa IFPE" value="{{ old('nome') }}" required>
                </div>
                
                {{-- Ano (AGORA INPUT DE TEXTO) --}}
                <div class="col-md-3 mb-3">
                    <label for="ano" class="form-label">Ano *</label>
                    <input type="text" class="form-control" id="ano" name="ano" placeholder="{{ date('Y') }}" 
                           value="{{ old('ano', date('Y')) }}" required>
                    {{-- A validação 'integer|digits:4' no Controller garante que este campo seja um ano válido --}}
                </div>
                
                {{-- Número de Times --}}
                <div class="col-md-3 mb-3">
                    <label for="numero_de_times" class="form-label">Máx Times *</label>
                    <input type="number" class="form-control" id="numero_de_times" name="numero_de_times" placeholder="4, 8, 16..." min="2" value="{{ old('numero_de_times') }}" required>
                </div>
            </div>

            {{-- Descrição --}}
            <div class="mb-4">
                <label for="descricao" class="form-label">Descrição (Opcional)</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="3">{{ old('descricao') }}</textarea>
            </div>
            
            <button type="submit" class="btn btn-warning">Cadastrar Campeonato</button>
        </form>
    </div>
    
    {{-- Seção de Listagem --}}
    <div class="section-card">
        <h4 class="section-title"><i class="fas fa-list-ul icon-gold"></i> Campeonatos Registrados ({{ $campeonatos->count() }})</h4>
        
        <div class="list-group">
            @forelse ($campeonatos as $campeonato)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h5>{{ $campeonato->nome }} ({{ $campeonato->ano }})</h5>
                        <p class="mb-0">ID: {{ $campeonato->id }} | Máx Times: {{ $campeonato->numero_de_times }}</p>
                        @if ($campeonato->descricao)
                            <small class="text-muted">{{ Str::limit($campeonato->descricao, 50) }}</small>
                        @endif
                    </div>
                    <div class="list-group-item-actions">
                        {{-- Link para ir para a tela de Equipes filtrada --}}
                        <a href="{{ route('gerenciamento.equipes', ['campeonato_id' => $campeonato->id]) }}" class="btn btn-sm btn-outline-secondary" title="Gerenciar Equipes">
                            <i class="fas fa-users"></i> Gerenciar
                        </a>
                        {{-- Futuros botões de edição/exclusão --}}
                        <button class="btn btn-sm btn-outline-info" title="Editar Campeonato" disabled><i class="fas fa-edit"></i></button>
                    </div>
                </div>
            @empty
                <div class="alert alert-info mb-0" role="alert">
                    Nenhum campeonato cadastrado ainda. Use o formulário acima.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>