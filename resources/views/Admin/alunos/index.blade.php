@extends('layout.site')

@section('titulo', 'Lista de Alunos')

@section('conteudo')
<div class="page-header">
    <h1 class="page-title">Alunos Cadastrados</h1>
    <a href="{{ route('admin.alunos.adicionar') }}" class="btn-custom btn-primary">
        <i class="material-icons">add</i> Novo Aluno
    </a>
</div>

<div class="custom-table-container">
    <table class="custom-table">
        <thead>
            <tr>
                <th>RA</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Imagem</th>
                <th>Curso(s)</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alunos as $linha)
                <tr>
                    <td>{{ $linha->ra }}</td>
                    <td>{{ $linha->nome }}</td>
                    <td>{{ $linha->email }}</td>
                    <td>{{ $linha->telefone }}</td>
                    <td>
                        @if($linha->imagem)
                            <img src="{{ asset($linha->imagem) }}"
                                alt="Imagem do Aluno"
                                style="width: 50px; height: 50px; object-fit: cover;">
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @forelse($linha->cursos as $curso)
                            <span style="background: #e2e8f0; padding: 2px 8px; border-radius: 4px; font-size: 12px; display: inline-block; margin: 2px; color: #1e293b; font-weight: 500;">
                                {{ $curso->nome ?? $curso->titulo }}
                            </span>
                        @empty
                            <span style="color: #94a3b8; font-style: italic;">Nenhum</span>
                        @endforelse
                    </td>
                    <td>{{ $linha->status }}</td>
                    <td style="display: flex; gap: 8px;">
                        <a href="{{ route('admin.alunos.editar', $linha->id) }}" class="btn-custom btn-secondary" style="padding: 5px 10px;">
                            <i class="material-icons" style="font-size: 18px;">edit</i>
                        </a>
                        <a href="{{ route('admin.alunos.excluir', $linha->id) }}" class="btn-custom btn-danger" style="padding: 5px 10px;" onclick="return confirm('Deseja excluir este aluno?')">
                            <i class="material-icons" style="font-size: 18px;">delete</i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-muted);">Nenhum aluno cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection