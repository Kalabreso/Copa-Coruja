<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Jogador - {{ $jogador->nome }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <style>
        body { 
            background-color: #f7f7f7; 
            padding-top: 20px; 
            font-family: Arial, sans-serif;
        }
        .section-card { 
            background-color: #ffffff; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); 
            padding: 30px; 
            margin-bottom: 20px; 
        }
        .section-title { 
            color: #d89b0d; 
            font-size: 1.5rem; 
            font-weight: bold; 
            margin-bottom: 20px; 
        }
        .btn-warning { 
            background-color: #d89b0d; 
            border-color: #d89b0d; 
            color: white; 
        }
        .info-box {
            background-color: #fff8e1;
            border: 1px solid #ffcc80;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="section-card">
        <h2 class="section-title"><i class="fas fa-edit"></i> Editando Jogador: {{ $jogador->nome }}</h2>
        
        <div class="info-box">
            <p class="mb-0">
                <i class="fas fa-trophy"></i> Campeonato: **{{ $campeonato->nome ?? 'N/A' }}**
            </p>
        </div>

        <form action="{{ route('gerenciamento.jogadores.update', $associacao->id) }}" method="POST">
            @csrf
            @method('PUT') 
            
            {{-- CAMPO OCULTO: ID do Campeonato para o redirecionamento --}}
            <input type="hidden" name="campeonatoId" value="{{ $campeonatoId }}">
            
            <div class="mb-3">
                <label for="nomeJogador" class="form-label">Nome Completo *</label>
                <input type="text" class="form-control" id="nomeJogador" name="nomeJogador" 
                       value="{{ old('nomeJogador', $jogador->nome) }}" required>
            </div>

            <div class="mb-3">
                <label for="numeroJogador" class="form-label">Número da Camisa</label>
                <input type="number" class="form-control" id="numeroJogador" name="numeroJogador" 
                       value="{{ old('numeroJogador', $jogador->numero) }}" min="1" max="99">
            </div>

            <div class="mb-3">
                <label for="posicaoJogador" class="form-label">Posição</label>
                <input type="text" class="form-control" id="posicaoJogador" name="posicaoJogador" 
                       value="{{ old('posicaoJogador', $jogador->posicao) }}">
            </div>

            <div class="mb-4">
                <label for="equipeJogador" class="form-label">Transferir para Equipe *</label>
                <select class="form-select" id="equipeJogador" name="equipeJogador" required>
                    
                @foreach ($opcoesEquipes as $timeCampeonatoId => $nomeTime)
                    <option value="{{ $timeCampeonatoId }}" 
                        {{ ($associacao->time_campeonato_id == $timeCampeonatoId) ? 'selected' : '' }}>
                        {{ $nomeTime }}
                    </option>
                @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-warning me-2">Salvar Alterações</button>
            
            {{-- CORREÇÃO DO LINK DE CANCELAR: Volta para a lista de jogadores do campeonato correto --}}
            <a href="{{ route('gerenciamento.jogadores', ['campeonatoId' => $campeonatoId]) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>