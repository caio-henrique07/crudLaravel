<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Curso;

class Aluno extends Model
{
    protected $table = 'alunos';

    protected $fillable = [
    'nome',
    'email',
    'telefone',
    'endereco',
    'data_nascimento',
    'ra',
    'id_curso',
    'periodo',
    'status',
    'imagem',
    ];

    public function cursos() {
        return $this->belongsToMany(Curso::class, 'aluno_curso');
    }
}