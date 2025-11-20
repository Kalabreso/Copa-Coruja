<?php

use App\Http\Controllers\GerenciamentoEsportivoController;
use App\Http\Controllers\CampeonatoController;
use App\Http\Controllers\EquipesController;
use App\Http\Controllers\JogadoresController;
use App\Http\Controllers\ArtilhariaController;
use App\Http\Controllers\PartidaController;
use Illuminate\Support\Facades\Route;

// ====================================================================
// ROTAS NOVAS: CAMPEONATOS
// ====================================================================
Route::get('/campeonatos', [CampeonatoController::class, 'indexCampeonatos'])->name('gerenciamento.campeonatos');
Route::post('/campeonatos/cadastrar', [CampeonatoController::class, 'storeCampeonato'])->name('gerenciamento.campeonatos.store');


// ====================================================================
// ROTAS CORRIGIDAS: Equipes
// ====================================================================
Route::get('/equipes', [EquipesController::class, 'indexEquipes'])->name('gerenciamento.equipes');
Route::post('/equipes/cadastrar', [EquipesController::class, 'storeEquipe'])->name('gerenciamento.equipes.store');// ROTAS PARA EDIÇÃO DE EQUIPES
Route::get('/equipes/{timeCampeonatoId}/editar', [App\Http\Controllers\EquipesController::class, 'editEquipe'])->name('gerenciamento.equipes.edit');
Route::put('/equipes/{timeCampeamentoId}', [App\Http\Controllers\EquipesController::class, 'updateEquipe'])->name('gerenciamento.equipes.update');

// ====================================================================
// ROTAS CORRIGIDAS: JOGADORES 
// ====================================================================

Route::get('/jogadores/{campeonatoId}', [JogadoresController::class, 'indexJogadores'])->name('gerenciamento.jogadores');
Route::post('/jogadores/cadastrar', [JogadoresController::class, 'storeJogador'])->name('gerenciamento.jogadores.store');
Route::get('/jogadores/{jogadorTimeCampeonatoId}/editar', [JogadoresController::class, 'editJogador'])->name('gerenciamento.jogadores.edit');
Route::put('/jogadores/{jogadorTimeCampeonatoId}', [JogadoresController::class, 'updateJogador'])->name('gerenciamento.jogadores.update');
Route::delete('/jogadores/{jogadorTimeCampeonatoId}', [JogadoresController::class, 'destroyJogador'])->name('gerenciamento.jogadores.destroy');
Route::get('/jogadores/detalhes/{jogadorId}', [JogadoresController::class, 'showJogador'])->name('gerenciamento.jogadores.show');

// ====================================================================
// ROTAS CORRIGIDAS: Classificacao 
// ====================================================================
Route::get('/', [GerenciamentoEsportivoController::class, 'indexClassificacao'])->name('gerenciamento.classificacao');

// ====================================================================
// ROTAS CORRIGIDAS: Artilharia 
// ====================================================================
Route::get('/artilharia/{partida_id}', [ArtilhariaController::class, 'indexArtilharia'])->name('gerenciamento.artilharia');
Route::post('/artilharia/{partida_id}/registrar-gols', [ArtilhariaController::class, 'storeGols'])->name('gerenciamento.artilharia.store');



// ====================================================================
// ROTAS CORRIGIDAS: Partida 
// ====================================================================
Route::get('/partidas', [PartidaController::class, 'indexPartidas'])->name('gerenciamento.partidas');
Route::post('/partidas/cadastrar', [PartidaController::class, 'storePartida'])->name('gerenciamento.partidas.store');