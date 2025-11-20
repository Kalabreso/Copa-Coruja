<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil de {{ $jogador->nome }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<style>
    :root {
        --color-primary: #d89b0d; /* Ouro */
        --color-background: #f4f4f7;
        --color-text-dark: #343a40;
        --color-text-subtle: #6c757d;
    }
    body { 
        background-color: var(--color-background); 
        padding-top: 20px; 
        font-family: Arial, sans-serif; 
    }
    .section-card { 
        background-color: #ffffff; 
        border-radius: 12px; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); 
        padding: 30px; 
        margin-bottom: 20px; 
    }
    .profile-header { 
        border-bottom: 2px solid var(--color-primary); 
        padding-bottom: 15px; 
        margin-bottom: 20px; 
    }
    .profile-header h2 { 
        color: var(--color-text-dark); 
        font-weight: 800; 
    }
    .profile-subtext {
        color: var(--color-primary);
        font-weight: 600;
    }
    .stat-card { 
        background-color: #fcfcfc;
        border: 1px solid #eee; 
        border-radius: 8px; 
        padding: 15px; 
        text-align: center; 
        margin-bottom: 15px;
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    .stat-value { 
        font-size: 2.2rem; 
        font-weight: bold; 
        color: var(--color-text-dark); 
    }
    .stat-label { 
        color: var(--color-text-subtle); 
        font-size: 0.9rem; 
    }
    .info-label { 
        font-weight: 600; 
        color: var(--color-text-dark); 
    }
</style>


</head>
<body>

    <div class="container">
    <div class="section-card">
        <p class="profile-subtext">
        @if ($historicoTimes->count() > 0)
            <strong>Times que já participou:</strong><br>

            @foreach ($historicoTimes as $hist)
                <span class="d-block">
                    • {{ $hist->timeCampeonato->time->nome ?? 'N/A' }}
                    — {{ $hist->timeCampeonato->campeonato->nome ?? 'N/A' }}
                    ({{ $hist->timeCampeonato->campeonato->ano ?? 'N/A' }})
                    — Grupo {{ $hist->timeCampeonato->grupo ?? 'N/A' }}
                </span>
            @endforeach
        @else
            <span class="text-danger">Nenhuma participação registrada.</span>
        @endif
    </p>


    <!-- Informações Pessoais / do Time -->
    <div class="row mb-4">
        <div class="col-md-4">
            <p><span class="info-label">Número da Camisa:</span> 
                <span class="badge bg-warning text-dark">{{ $jogador->numero ?? 'N/A' }}</span>
            </p>
        </div>
        <div class="col-md-4">
            <p><span class="info-label">Posição:</span> {{ $jogador->posicao ?? 'N/A' }}</p>
        </div>
        <div class="col-md-4">
            <p><span class="info-label">ID do Jogador:</span> {{ $jogador->id }}</p>
        </div>
    </div>

    <h3 class="section-title" style="border-bottom: none;">Estatísticas na Carreira</h3>

    <!-- Cartões de Estatísticas Agregadas -->
        @if ($jogador->estatisticas()->count() > 0)
            <div class="row">
                <!-- Total de Gols -->
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-value text-success">{{ $jogador->totalGols() }}</div>
                        <div class="stat-label">Gols Marcados</div>
                    </div>
                </div>

                <!-- Partidas Jogadas -->
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-value">{{ $jogador->estatisticas()->count() }}</div>
                        <div class="stat-label">Partidas Jogadas</div>
                    </div>
                </div>

                <!-- Cartões Amarelos -->
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-value text-warning">{{ $jogador->totalAmarelos() }}</div>
                        <div class="stat-label">Cartões Amarelos</div>
                    </div>
                </div>

                <!-- Cartões Vermelhos -->
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-value text-danger">{{ $jogador->totalVermelhos() }}</div>
                        <div class="stat-label">Cartões Vermelhos</div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> Nenhuma estatística encontrada para este jogador.
            </div>
        @endif

</div>

{{-- NOVO BLOCO: Histórico de Participações (Equipes) --}}
<div class="section-card mt-4">
    <h3 class="section-title" style="border-bottom: 1px solid #eee; padding-bottom: 10px;">
        <i class="fas fa-history" style="color: var(--color-primary);"></i> Histórico de Participações
    </h3>
    
    @forelse ($historicoTimes as $historico)
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div>
                <strong>{{ $historico->timeCampeonato->time->nome ?? 'Time Desconhecido' }}</strong>
                <small class="text-muted">
                    - {{ $historico->timeCampeonato->campeonato->nome ?? 'Campeonato Desconhecido' }} ({{ $historico->timeCampeonato->campeonato->ano ?? 'N/A' }})
                </small>
            </div>
            <div>
                <span class="badge bg-secondary">Grupo {{ $historico->timeCampeonato->grupo ?? 'N/A' }}</span>
                <span class="badge bg-light text-dark border">ID Ass.: {{ $historico->id }}</span>
            </div>
        </div>
    @empty
        <p class="text-muted">Este jogador não possui associações históricas ou atuais registradas.</p>
    @endforelse
</div>


</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>