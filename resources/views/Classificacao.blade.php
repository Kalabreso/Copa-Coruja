<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação - Sistema de Gerenciamento Esportivo</title>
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
        
        /* Estilos da Tabela de Classificação */
        .group-container {
            border: 1px solid #f0f0f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            background-color: #ffffff;
        }
        .group-title {
            color: #d89b0d;
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        .table-classification th {
            font-weight: bold;
            color: #d89b0d;
            text-align: center;
            vertical-align: middle;
            font-size: 0.8rem;
        }
        .table-classification td {
            text-align: center;
            vertical-align: middle;
            font-size: 0.9rem;
            padding: 5px;
        }
        .table-classification .equipe-col {
            text-align: left;
            font-weight: 600;
        }
        .table-classification tbody tr:nth-child(odd) {
            background-color: #fcfcfc;
        }
        .action-icon-edit {
            color: #d89b0d;
            cursor: pointer;
            margin-right: 5px;
        }
        .action-icon-delete {
            color: #dc3545;
            cursor: pointer;
        }
        .positive-sg {
            color: #5cb85c; /* Verde */
            font-weight: bold;
        }
        .negative-sg {
            color: #dc3545; /* Vermelho */
            font-weight: bold;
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
        <li class="nav-item"><a class="nav-link active" href="{{ route('gerenciamento.classificacao') }}"><i class="fas fa-trophy icon-gold"></i> Classificação</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.campeonatos') }}"><i class="fas fa-calendar-alt icon-gold"></i> Campeonatos</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gerenciamento.equipes') }}"><i class="fas fa-users icon-gold"></i> Equipes</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ route('gerenciamento.partidas') }}"><i class="fas fa-flag-checkered icon-gold"></i> Partidas</a></li>
        <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-chart-bar icon-gold"></i> Estatísticas</a></li>
    </ul>

    <div class="section-card mb-4">
        <h4 class="section-title"><i class="fas fa-plus icon-gold"></i> Adicionar Equipe</h4>
        <form class="row g-3 align-items-end">
            <div class="col-md-5 col-sm-12">
                <label for="nomeEquipe" class="form-label visually-hidden">Nome da Equipe</label>
                <input type="text" class="form-control" id="nomeEquipe" placeholder="Nome da equipe" required>
            </div>
            <div class="col-md-5 col-sm-12">
                <label for="grupoEquipe" class="form-label visually-hidden">Grupo</label>
                <input type="text" class="form-control" id="grupoEquipe" placeholder="Grupo" required>
            </div>
            <div class="col-md-2 col-sm-12">
                <button type="submit" class="btn btn-warning w-100">Adicionar</button>
            </div>
        </form>
    </div>
    
    <div class="group-container">
        <div class="group-title">GRUPO A</div>
        <div class="table-responsive">
            <table class="table table-sm table-borderless table-classification">
                <thead>
                    <tr>
                        <th>POS</th>
                        <th class="equipe-col">EQUIPE</th>
                        <th>P</th>
                        <th>J</th>
                        <th>V</th>
                        <th>E</th>
                        <th>D</th>
                        <th>GP</th>
                        <th>GC</th>
                        <th>SG</th>
                        <th>AÇÕES</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1º</td>
                        <td class="equipe-col">INFO22</td>
                        <td>9</td>
                        <td>3</td>
                        <td>3</td>
                        <td>0</td>
                        <td>0</td>
                        <td>8</td>
                        <td>2</td>
                        <td class="positive-sg">+6</td>
                        <td>
                            <i class="fas fa-edit action-icon-edit" title="Editar"></i>
                            <i class="fas fa-trash-alt action-icon-delete" title="Excluir"></i>
                        </td>
                    </tr>
                    <tr>
                        <td>2º</td>
                        <td class="equipe-col">MAMB</td>
                        <td>6</td>
                        <td>3</td>
                        <td>2</td>
                        <td>0</td>
                        <td>1</td>
                        <td>5</td>
                        <td>3</td>
                        <td class="positive-sg">+2</td>
                        <td>
                            <i class="fas fa-edit action-icon-edit" title="Editar"></i>
                            <i class="fas fa-trash-alt action-icon-delete" title="Excluir"></i>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="group-container">
        <div class="group-title">GRUPO B</div>
        <div class="table-responsive">
            <table class="table table-sm table-borderless table-classification">
                <thead>
                    <tr>
                        <th>POS</th>
                        <th class="equipe-col">EQUIPE</th>
                        <th>P</th>
                        <th>J</th>
                        <th>V</th>
                        <th>E</th>
                        <th>D</th>
                        <th>GP</th>
                        <th>GC</th>
                        <th>SG</th>
                        <th>AÇÕES</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1º</td>
                        <td class="equipe-col">MEC23</td>
                        <td>7</td>
                        <td>3</td>
                        <td>2</td>
                        <td>1</td>
                        <td>0</td>
                        <td>6</td>
                        <td>2</td>
                        <td class="positive-sg">+4</td>
                        <td>
                            <i class="fas fa-edit action-icon-edit" title="Editar"></i>
                            <i class="fas fa-trash-alt action-icon-delete" title="Excluir"></i>
                        </td>
                    </tr>
                    <tr>
                        <td>2º</td>
                        <td class="equipe-col">MEC24</td>
                        <td>4</td>
                        <td>3</td>
                        <td>1</td>
                        <td>1</td>
                        <td>1</td>
                        <td>3</td>
                        <td>4</td>
                        <td class="negative-sg">-1</td>
                        <td>
                            <i class="fas fa-edit action-icon-edit" title="Editar"></i>
                            <i class="fas fa-trash-alt action-icon-delete" title="Excluir"></i>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>