<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\Curso;

class AdminController extends Controller
{
    public function index()
    {
        // Busca a contagem total de alunos e cursos para exibir no painel
        $totalAlunos = Aluno::count();
        $totalCursos = Curso::count();

        return view('admin.index', compact('totalAlunos', 'totalCursos'));
    }
}