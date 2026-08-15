@extends('layout.site')

@section('titulo', 'Lista de Cursos')

@section('conteudo')
<div class="page-header">
    <h1 class="page-title">Cursos Cadastrados</h1>
    <a href="{{ route('admin.cursos.adicionar') }}" class="btn-custom btn-primary">
        <i class="material-icons">add</i> Novo Curso
    </a>
</div>

<div class="custom-table-container">
    <table class="custom-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome do Curso</th>
                <th>Carga Horária</th>
                <th>Valor</th>
                <th>Imagem</th>
                <th>Publicado</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cursos as $curso)
                <tr>
                    <td>{{ $curso->id }}</td>
                    <td>{{ $curso->nome }}</td>
                    <td>{{ $curso->carga_horaria ? $curso->carga_horaria . ' h' : '-' }}</td>
                    <td>{{ $curso->valor ? 'R$ ' . number_format($curso->valor, 2, ',', '.') : '-' }}</td>
                    <td>
                        @if($curso->imagem)
                            <img src="{{ asset($curso->imagem) }}"
                                alt="Imagem do Curso"
                                style="width: 50px; height: 50px; object-fit: cover;">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ ucfirst($curso->publicado ?? 'não') }}</td>
                    <td style="display: flex; gap: 8px;">
                        <a href="{{ route('admin.cursos.editar', $curso->id) }}" class="btn-custom btn-secondary" style="padding: 5px 10px;">
                            <i class="material-icons" style="font-size: 18px;">edit</i>
                        </a>
                        <a href="{{ route('admin.cursos.excluir', $curso->id) }}" class="btn-custom btn-danger" style="padding: 5px 10px;" onclick="return confirm('Deseja excluir este curso?')">
                            <i class="material-icons" style="font-size: 18px;">delete</i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-muted);">Nenhum curso cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection