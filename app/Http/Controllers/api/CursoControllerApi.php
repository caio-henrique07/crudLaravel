<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Curso;

class CursoControllerApi extends Controller
{
    // Listar todos os cursos (com lista de alunos vinculados)
    public function index()
    {
        $cursos = Curso::with('alunos')->get();
        return response()->json($cursos, 200);
    }

    // Criar novo curso
    public function store(Request $req)
    {
        $req->validate([
            'nome'          => 'required|string|max:255',
            'descricao'     => 'nullable|string',
            'carga_horaria' => 'nullable|numeric',
            'valor'         => 'nullable|numeric',
        ]);

        $dados = $req->only(['nome', 'descricao', 'carga_horaria', 'valor']);
        $dados['publicado'] = $req->has('publicado') ? 'sim' : 'nao';

        // Upload de imagem
        if ($req->hasFile('arquivo') || $req->hasFile('imagem')) {
            $campoImagem = $req->hasFile('arquivo') ? 'arquivo' : 'imagem';
            $imagem = $req->file($campoImagem);
            $nomeImagem = "imagem_" . rand(1111, 9999) . "." . $imagem->guessClientExtension();
            $dir = "img/cursos";
            $imagem->move(public_path($dir), $nomeImagem);
            $dados['imagem'] = $dir . "/" . $nomeImagem;
        }

        $novoCurso = Curso::create($dados);

        return response()->json($novoCurso, 201);
    }

    // Exibir um curso específico e seus alunos
    public function show($id)
    {
        $curso = Curso::with('alunos')->find($id);

        if (!$curso) {
            return response()->json(['mensagem' => 'Curso não encontrado'], 404);
        }

        return response()->json($curso, 200);
    }

    // Atualizar curso
    public function update(Request $req, $id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json(['mensagem' => 'Curso não encontrado'], 404);
        }

        $req->validate([
            'nome'          => 'sometimes|required|string|max:255',
            'descricao'     => 'nullable|string',
            'carga_horaria' => 'nullable|numeric',
            'valor'         => 'nullable|numeric',
        ]);

        $dados = $req->only(['nome', 'descricao', 'carga_horaria', 'valor']);

        if ($req->has('publicado')) {
            $dados['publicado'] = $req->publicado ? 'sim' : 'nao';
        }

        // Atualização de imagem
        if ($req->hasFile('arquivo') || $req->hasFile('imagem')) {
            if ($curso->imagem && file_exists(public_path($curso->imagem))) {
                @unlink(public_path($curso->imagem));
            }

            $campoImagem = $req->hasFile('arquivo') ? 'arquivo' : 'imagem';
            $imagem = $req->file($campoImagem);
            $nomeImagem = "imagem_" . rand(1111, 9999) . "." . $imagem->guessClientExtension();
            $dir = "img/cursos";
            $imagem->move(public_path($dir), $nomeImagem);
            $dados['imagem'] = $dir . "/" . $nomeImagem;
        }

        $curso->update($dados);

        return response()->json($curso, 200);
    }

    // Excluir curso
    public function destroy($id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json(['mensagem' => 'Curso não encontrado'], 404);
        }

        if ($curso->imagem && file_exists(public_path($curso->imagem))) {
            @unlink(public_path($curso->imagem));
        }

        $curso->delete();

        return response()->json(['mensagem' => 'Curso removido com sucesso'], 200);
    }
}