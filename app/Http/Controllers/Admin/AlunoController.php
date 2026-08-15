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
        $alunos = Aluno::with('curso')->get();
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
            'id_curso'        => 'required|exists:cursos,id',
            'periodo'         => 'required|string',
            'status'          => 'required|string',
            'imagem'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $dados = array_filter($request->except('_token'), function ($val) {
            return !is_null($val);
        });

        if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {
            $imagem = $request->file('imagem');
            $num = rand(1111, 9999);
            $dir = "img/alunos";
            $ex = $imagem->guessClientExtension();
            $nomeImagem = "imagem_" . $num . "." . $ex;
            
            $imagem->move(public_path($dir), $nomeImagem);
            $dados['imagem'] = $dir . "/" . $nomeImagem;
        }

        Aluno::create($dados);

        return redirect()->route('admin.alunos')->with('sucesso', 'Aluno cadastrado com sucesso!');
    }

    public function editar($id)
    {
        $linha = Aluno::findOrFail($id);
        $cursos = Curso::all();
        return view('admin.alunos.editar', compact('linha', 'cursos'));
    }

    public function atualizar(Request $request, $id)
    {
        $aluno = Aluno::findOrFail($id);

        $request->validate([
            'nome'            => 'required|string|max:255',
            'email'           => 'required|email|unique:alunos,email,' . $id,
            'telefone'        => 'required|string',
            'endereco'        => 'required|string',
            'data_nascimento' => 'required|date',
            'ra'              => 'required|string|unique:alunos,ra,' . $id,
            'id_curso'        => 'required|exists:cursos,id',
            'periodo'         => 'required|string',
            'status'          => 'required|string',
            'imagem'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $dados = array_filter($request->except(['_token', '_method']), function ($val) {
            return !is_null($val);
        });

        if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {
            if ($aluno->imagem && file_exists(public_path($aluno->imagem))) {
                @unlink(public_path($aluno->imagem));
            }

            $imagem = $request->file('imagem');
            $num = rand(1111, 9999);
            $dir = "img/alunos";
            $ex = $imagem->guessClientExtension();
            $nomeImagem = "imagem_" . $num . "." . $ex;

            $imagem->move(public_path($dir), $nomeImagem);
            $dados['imagem'] = $dir . "/" . $nomeImagem;
        }

        $aluno->update($dados);

        return redirect()->route('admin.alunos')->with('sucesso', 'Aluno atualizado com sucesso!');
    }

    public function excluir($id)
    {
        $aluno = Aluno::findOrFail($id);

        if ($aluno->imagem && file_exists(public_path($aluno->imagem))) {
            @unlink(public_path($aluno->imagem));
        }

        $aluno->delete();

        return redirect()->route('admin.alunos')->with('sucesso', 'Aluno excluído com sucesso!');
    }
}