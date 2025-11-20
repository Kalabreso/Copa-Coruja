<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artilharia - Sistema de Gerenciamento Esportivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --color-primary: #d89b0d; /* Ouro */
            --color-background: #f4f4f7;
            --color-text-dark: #343a40;
            --color-text-subtle: #6c757d;
            --color-success: #28a745;
            --color-info: #17a2b8;
        }
        body {
            background-color: var(--color-background);
            padding-top: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header-title {
            color: var(--color-primary);
            font-weight: 800;
        }
        .icon-gold {
            color: var(--color-primary);
            margin-right: 5px;
        }
        .section-card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 25px;
            margin-bottom: 30px;
        }
        .section-title-form {
            color: var(--color-primary);
            font-size: 1.4rem;
            font-weight: 600;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .nav-tabs .nav-link {
            color: var(--color-text-subtle);
            border-color: transparent;
            border-bottom: 3px solid transparent;
            font-weight: 500;
            transition: color 0.3s, border-bottom 0.3s;
        }
        .nav-tabs .nav-link.active {
            color: var(--color-primary);
            border-bottom: 3px solid var(--color-primary);
        }
        .nav-tabs .nav-link:hover {
            color: var(--color-primary);
        }
        .stats-box {
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 120px;
            transition: transform 0.2s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            background-color: #ffffff;
            color: var(--color-text-dark);
        }
        .stats-box:hover {
            transform: translateY(-2px);
        }

        .stats-box .value {
            font-size: 2.8rem;
            line-height: 1;
            color: var(--color-text-dark);
        }
        .stats-box .label {
            font-size: 0.9rem;
            color: var(--color-text-subtle);
            margin-top: 5px;
        }
        .icon-style {
            font-size: 2rem;
            margin-bottom: 8px;
        }
        .box-1 .icon-style { color: var(--color-primary); } 
        .box-2 .icon-style { color: var(--color-success); }
        .box-3 .icon-style { color: var(--color-info); }
        .table th {
            color: var(--color-primary);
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
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.equipes') }}"><i class="fas fa-users icon-gold"></i> Equipes</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.partidas') }}"><i class="fas fa-flag-checkered icon-gold"></i> Partidas</a></li>
        <li class="nav-item"><a class="nav-link active" href="#"><i class="fas fa-chart-bar icon-gold"></i> Estatísticas</a></li>
    </ul>
<div class="section-card text-center mb-4">
    <h2 class="header-title">
        {{ $partida->equipeA->nome }} 
        <span style="color: #6c757d; font-weight: 300;"> VS </span> 
        {{ $partida->equipeB->nome }}
    </h2>

    <p class="text-muted" style="font-size: 1.1rem;">
        <i class="fas fa-calendar-alt icon-gold"></i>
        {{ \Carbon\Carbon::parse($partida->data_hora)->format('d/m/Y H:i') }}
    </p>

    <p class="text-muted">
        <i class="fas fa-map-marker-alt icon-gold"></i>
        <strong>{{ $partida->local }}</strong>
    </p>

    <p class="text-muted">
        <i class="fas fa-flag icon-gold"></i>
        Fase: <strong>{{ $partida->fase }}</strong>
    </p>

    <p class="text-muted">
        <i class="fas fa-trophy icon-gold"></i>
        Campeonato: <strong>{{ $partida->campeonato->nome }}</strong>
    </p>
</div>
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="stats-box box-1">
                <i class="fas fa-bullseye icon-style"></i>
                <div class="value">{{ $totalGols }}</div> 
                <div class="label">Total de Gols</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-box box-2">
                <i class="fas fa-trophy icon-style"></i>
                <div class="value">{{ $maiorArtilheiroGols }}</div> 
                <div class="label">Gols do Maior Artilheiro</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-box box-3">
                <i class="fas fa-crosshairs icon-style"></i>
                <div class="value">{{ $mediaGols }}</div> 
                <div class="label">Média de Gols por Jogador</div>
            </div>
        </div>
    </div>
    <div class="section-card mt-3">
        <h4 class="section-title-form"><i class="fas fa-plus icon-gold"></i> Registrar Gols</h4>
       <form action="{{ route('gerenciamento.artilharia.store', $partida->id) }}" method="POST">
            @csrf
           <div class="mb-3">
                <label for="jogador_id" class="form-label">Jogador *</label>
                <select class="form-select" id="jogador_id" name="jogador_id" required>
                    <option value="" selected>Selecionar jogador</option>
                    @foreach ($opcoesJogadores as $jogadorId => $nomeJogador)
                        <option value="{{ $jogadorId }}">{{ $nomeJogador }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="numeroGols" class="form-label">Gols *</label>
                <input type="number" class="form-control" id="numeroGols" name="numeroGols" placeholder="Nº de gols" min="0" required>
            </div>
            <div class="mb-3">
                <label for="cartaoAmarelo" class="form-label">Cartão Amarelo</label>
                <input type="number" class="form-control" id="cartaoAmarelo" name="cartaoAmarelo" placeholder="0 ou 1" min="0" max="1">
            </div>
            <div class="mb-3">
                <label for="cartaoVermelho" class="form-label">Cartão Vermelho</label>
                <input type="number" class="form-control" id="cartaoVermelho" name="cartaoVermelho" placeholder="0 ou 1" min="0" max="1">
            </div>           
            <button type="submit" class="btn btn-warning">Registrar Estatísticas</button>
        </form>
    </div>
    <div class="section-card mt-3">
        <h4 class="section-title-form"><i class="fas fa-list-ol icon-gold"></i> Top Artilheiros</h4>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>POS</th>
                        <th>JOGADOR</th>
                        <th>GOLS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($artilheiros as $posicao => $artilheiro)
                    <tr>
                        <td>{{ $posicao + 1 }}º</td>
                        <td>{{ $artilheiro->jogador->nome }}</td> 
                        <td>**{{ $artilheiro->total_gols }}**</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-muted">Nenhum gol registrado até o momento.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>