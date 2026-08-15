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

    public function curso() {
        return $this->belongsTo(Curso::class, 'id_curso');
    }
}