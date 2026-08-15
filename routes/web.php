<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AlunoController;
use App\Http\Controllers\Admin\CursoController;

// Redireciona a raiz ('/') automaticamente para o Hub Central (/admin)
Route::redirect('/', '/admin');

// GRUPO ADMINISTRATIVO CENTRALIZADO
Route::prefix('admin')->group(function () {

    // 1. HUB CENTRAL
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');

    // 2. MÓDULO DE ALUNOS
    Route::prefix('alunos')->group(function () {
        Route::get('/', [AlunoController::class, 'index'])->name('admin.alunos');
        Route::get('/adicionar', [AlunoController::class, 'adicionar'])->name('admin.alunos.adicionar');
        Route::post('/salvar', [AlunoController::class, 'salvar'])->name('admin.alunos.salvar');
        Route::get('/editar/{id}', [AlunoController::class, 'editar'])->name('admin.alunos.editar');
        Route::put('/atualizar/{id}', [AlunoController::class, 'atualizar'])->name('admin.alunos.atualizar');
        Route::get('/excluir/{id}', [AlunoController::class, 'excluir'])->name('admin.alunos.excluir');
    });

    // 3. MÓDULO DE CURSOS
    Route::prefix('cursos')->group(function () {
        Route::get('/', [CursoController::class, 'index'])->name('admin.cursos');
        Route::get('/adicionar', [CursoController::class, 'adicionar'])->name('admin.cursos.adicionar');
        Route::post('/salvar', [CursoController::class, 'salvar'])->name('admin.cursos.salvar');
        Route::get('/editar/{id}', [CursoController::class, 'editar'])->name('admin.cursos.editar');
        Route::put('/atualizar/{id}', [CursoController::class, 'atualizar'])->name('admin.cursos.atualizar');
        Route::get('/excluir/{id}', [CursoController::class, 'excluir'])->name('admin.cursos.excluir');
    });

});