<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\Curso;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    public function index()
    {
        $alunos = Aluno::with('cursos')->get();

        return view('admin.alunos.index', compact('alunos'));
    }

    public function adicionar()
    {
        $cursos = Curso::all();
        $linha = new Aluno();

        return view('admin.alunos.adicionar', compact('cursos', 'linha'));
    }

    public function salvar(Request $request)
    {
        $request->validate([
            'nome'            => 'required|string|max:255',
            'email'           => 'required|email|unique:alunos,email',
            'telefone'        => 'required|string',
            'endereco'        => 'required|string',
            'data_nascimento' => 'required|date',
            'ra'              => 'required|string|unique:alunos,ra',

            'cursos'          => 'required|array|min:1',
            'cursos.*'        => 'exists:cursos,id',

            'periodo'         => 'required|in:Matutino,Vespertino,Noturno',
            'status'          => 'required|in:Ativo,Inativo',

            'imagem'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Não salva cursos diretamente na tabela alunos
        $dados = $request->except(['_token', 'cursos']);

        // Upload da imagem
        if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {

            $imagem = $request->file('imagem');
            $num = rand(1111, 9999);
            $dir = 'img/alunos';
            $ex = $imagem->guessClientExtension();
            $nomeImagem = 'imagem_' . $num . '.' . $ex;

            $imagem->move(public_path($dir), $nomeImagem);

            $dados['imagem'] = $dir . '/' . $nomeImagem;
        }

        // Cria o aluno
        $aluno = Aluno::create($dados);

        // Salva os cursos selecionados na tabela aluno_curso
        $aluno->cursos()->sync($request->cursos);

        return redirect()
            ->route('admin.alunos')
            ->with('sucesso', 'Aluno cadastrado com sucesso!');
    }

    public function editar(int $id)
    {
        $linha = Aluno::with('cursos')->findOrFail($id);
        $cursos = Curso::all();

        return view('admin.alunos.editar', compact('linha', 'cursos'));
    }

    public function atualizar(Request $request, int $id)
    {
        $aluno = Aluno::findOrFail($id);

        $request->validate([
            'nome'            => 'required|string|max:255',
            'email'           => 'required|email|unique:alunos,email,' . $id,
            'telefone'        => 'required|string',
            'endereco'        => 'required|string',
            'data_nascimento' => 'required|date',
            'ra'              => 'required|string|unique:alunos,ra,' . $id,

            'cursos'          => 'required|array|min:1',
            'cursos.*'        => 'exists:cursos,id',

            'periodo'         => 'required|in:Matutino,Vespertino,Noturno',
            'status'          => 'required|in:Ativo,Inativo',

            'imagem'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Não salva cursos diretamente na tabela alunos
        $dados = $request->except(['_token', '_method', 'cursos']);

        // Upload de nova imagem
        if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {

            // Exclui a imagem antiga
            if ($aluno->imagem && file_exists(public_path($aluno->imagem))) {
                @unlink(public_path($aluno->imagem));
            }

            $imagem = $request->file('imagem');
            $num = rand(1111, 9999);
            $dir = 'img/alunos';
            $ex = $imagem->guessClientExtension();
            $nomeImagem = 'imagem_' . $num . '.' . $ex;

            $imagem->move(public_path($dir), $nomeImagem);

            $dados['imagem'] = $dir . '/' . $nomeImagem;
        }

        // Atualiza os dados do aluno
        $aluno->update($dados);

        // Atualiza os cursos selecionados
        $aluno->cursos()->sync($request->cursos);

        return redirect()
            ->route('admin.alunos')
            ->with('sucesso', 'Aluno atualizado com sucesso!');
    }

    public function excluir(int $id)
    {
        $aluno = Aluno::findOrFail($id);

        if ($aluno->imagem && file_exists(public_path($aluno->imagem))) {
            @unlink(public_path($aluno->imagem));
        }

        $aluno->delete();

        return redirect()
            ->route('admin.alunos')
            ->with('sucesso', 'Aluno excluído com sucesso!');
    }
}