<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';

    protected $fillable = [
        'nome',
        'titulo',
        'descricao',
        'carga_horaria',
        'imagem',
        'valor',
        'publicado'
    ];

    public function alunos()
    {
        return $this->belongsToMany(Aluno::class, 'aluno_curso');
    }
}