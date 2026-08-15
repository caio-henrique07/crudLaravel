<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Curso;

class CursoController extends Controller
{
    public function index() 
    {
        $cursos = Curso::all();
        return view('admin.cursos.index', compact('cursos'));
    }

    public function adicionar() 
    {
        $curso = new Curso();
        return view('admin.cursos.adicionar', compact('curso'));
    }

    public function salvar(Request $req) 
    {
        $req->validate([
            'nome' => 'required|string|max:255',
        ]);

        $dados = $req->only(['nome', 'descricao', 'carga_horaria', 'valor']);
        $dados['publicado'] = $req->has('publicado') ? 'sim' : 'não';

        $campoImagem = $req->hasFile('arquivo') ? 'arquivo' : ($req->hasFile('imagem') ? 'imagem' : null);

        if ($campoImagem) { 
            $imagem = $req->file($campoImagem); 
            $num = rand(1111, 9999); 
            $dir = "img/cursos"; 
            $ex = $imagem->guessClientExtension(); 
            $nomeImagem = "imagem_".$num.".".$ex; 
            $imagem->move(public_path($dir), $nomeImagem); 
            $dados['imagem'] = $dir."/".$nomeImagem; 
        }

        Curso::create($dados);

        return redirect()->route('admin.cursos');
    }

    public function editar($id) 
    {
        $curso = Curso::findOrFail($id);
        return view('admin.cursos.editar', compact('curso'));
    }

    public function atualizar(Request $req, $id) 
    {
        $req->validate([
            'nome' => 'required|string|max:255',
        ]);

        $curso = Curso::findOrFail($id);
        $dados = $req->only(['nome', 'descricao', 'carga_horaria', 'valor']);
        $dados['publicado'] = $req->has('publicado') ? 'sim' : 'não';

        $campoImagem = $req->hasFile('arquivo') ? 'arquivo' : ($req->hasFile('imagem') ? 'imagem' : null);

        if ($campoImagem) { 
            if ($curso->imagem && file_exists(public_path($curso->imagem))) {
                @unlink(public_path($curso->imagem));
            }

            $imagem = $req->file($campoImagem); 
            $num = rand(1111, 9999); 
            $dir = "img/cursos"; 
            $ex = $imagem->guessClientExtension(); 
            $nomeImagem = "imagem_".$num.".".$ex; 
            $imagem->move(public_path($dir), $nomeImagem); 
            $dados['imagem'] = $dir."/".$nomeImagem; 
        }

        $curso->update($dados);

        return redirect()->route('admin.cursos');
    }

    public function excluir($id) 
    {
        $curso = Curso::findOrFail($id);

        if ($curso->imagem && file_exists(public_path($curso->imagem))) {
            @unlink(public_path($curso->imagem));
        }

        $curso->delete();

        return redirect()->route('admin.cursos');
    }
}