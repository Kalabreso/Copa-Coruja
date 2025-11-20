<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Equipe - {{ $time->nome }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f7f7f7; padding-top: 20px; font-family: Arial, sans-serif; }
.section-card { background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); padding: 30px; margin-bottom: 20px; }
.section-title { color: #d89b0d; font-size: 1.5rem; font-weight: bold; margin-bottom: 20px; }
.btn-warning { background-color: #d89b0d; border-color: #d89b0d; color: white; }
</style>
</head>
<body>

<div class="container">
<div class="section-card">
<h2 class="section-title"><i class="fas fa-edit"></i> Editando Equipe: {{ $time->nome }}</h2>

    <form action="{{ route('gerenciamento.equipes.update', $associacao->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Campo oculto para passar o ID do Time base para a validação -->
        <input type="hidden" name="time_id" value="{{ $time->id }}">

        <!-- Nome da Equipe -->
        <div class="mb-3">
            <label for="nomeEquipe" class="form-label">Nome da Equipe *</label>
            <input type="text" class="form-control" id="nomeEquipe" name="nomeEquipe" 
                   value="{{ old('nomeEquipe', $time->nome) }}" required>
        </div>

        <!-- Grupo -->
        <div class="mb-4">
            <label for="grupoEquipe" class="form-label">Grupo *</label>
            <select class="form-select" id="grupoEquipe" name="grupoEquipe" required>
                @foreach ($grupos as $grupo)
                    <option value="{{ $grupo }}" 
                        {{ ($associacao->grupo == $grupo) ? 'selected' : '' }}>
                        Grupo {{ $grupo }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <button type="submit" class="btn btn-warning me-2">Salvar Alterações</button>
        <a href="{{ route('gerenciamento.equipes') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>


</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>