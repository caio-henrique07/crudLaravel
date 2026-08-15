@extends('layout.site')

@section('titulo', 'Editar Curso')

@section('conteudo')
<div class="page-header">
    <h1 class="page-title">Editar Curso</h1>
    <a href="{{ route('admin.cursos') }}" class="btn-custom btn-secondary">
        <i class="material-icons">arrow_back</i> Voltar
    </a>
</div>

<div class="custom-card">
    <form action="{{ route('admin.cursos.atualizar', $curso->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.cursos._form')

        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn-custom btn-primary">
                <i class="material-icons">save</i> Atualizar
            </button>
            <a href="{{ route('admin.cursos') }}" class="btn-custom btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection