<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Curso;

class CursoController extends Controller
{
    // repare que a chamada do metodo all é "::all()"
    public function index() {
        $rows = Curso::all();
        return view('admin.cursos.index', compact('rows'));
    }

    public function adicionar() {
        return view('admin.cursos.adicionar');
    }

    // --- MÉTODO NOVO: SALVAR O CADASTRO ---
    public function salvar(Request $req) {
        $dados = $req->all();

        // Trata o checkbox do publicado
        if (isset($dados['publicado'])) {
            $dados['publicado'] = 'sim';
        } else {
            $dados['publicado'] = 'não'; 
        }

        // Trata o upload da imagem
        if ($req->hasFile('arquivo')) { 
            $imagem = $req->file('arquivo'); 
            $num = rand(1111, 9999); 
            $dir = "img/cursos/"; 
            $ex = $imagem->guessClientExtension(); 
            $nomeImagem = "imagem_".$num.".".$ex; 
            $imagem->move($dir, $nomeImagem); 
            $dados['imagem'] = $dir."/".$nomeImagem; 
        }

        // Salva os dados no banco usando a Model
        Curso::create($dados);

        // Retorna para a lista de cursos
        return redirect()->route('admin.cursos');
    }

    public function editar($id) {
        // repare que ele recebe o id da ROTA
        $linha = Curso::find($id);
        // carrega o registro (realiza um select e um fetch internamente)
        return view('admin.cursos.editar', compact('linha'));
        // manda o registro encontrado para ser editado na visão
    }

    // --- MÉTODO NOVO: ATUALIZAR O REGISTRO ---
    public function atualizar(Request $req, $id) {
        $dados = $req->all();

        // Trata o checkbox do publicado na edição
        if (isset($dados['publicado'])) {
            $dados['publicado'] = 'sim';
        } else {
            $dados['publicado'] = 'não'; 
        }

        // Trata o upload de imagem na edição (caso o usuário envie uma nova foto)
        if ($req->hasFile('arquivo')) { 
            $imagem = $req->file('arquivo'); 
            $num = rand(1111, 9999); 
            $dir = "img/cursos/"; 
            $ex = $imagem->guessClientExtension(); 
            $nomeImagem = "imagem_".$num.".".$ex; 
            $imagem->move($dir, $nomeImagem); 
            $dados['imagem'] = $dir."/".$nomeImagem; 
        }

        // Encontra o registro existente e o atualiza com os novos dados
        Curso::find($id)->update($dados);

        // Retorna para a lista de cursos
        return redirect()->route('admin.cursos');
    }

    public function excluir($id) {
        // repare que ele recebe o id da ROTA
        Curso::find($id)->delete();
        // apos selecionar o registro, é chamado o
        // método DELETE do OBJETO registro
        return redirect()->route('admin.cursos');
        // abre a visão da lista de cursos
    }
}