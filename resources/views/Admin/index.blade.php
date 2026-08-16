@extends('layout.site')

@section('titulo', 'Hub de Gerenciamento')

@section('conteudo')
<div class="hub-container">
    <div class="hub-header">
        <h2>Painel de Gerenciamento</h2>
        <p>Selecione um dos módulos abaixo para gerenciar os registros da instituição</p>
    </div>

    <div class="hub-grid">
        <!-- Card de Alunos -->
        <div class="hub-card alunos">
            <div class="card-icon">
                <i class="material-icons">school</i>
            </div>
            <div class="card-title">Alunos</div>
            <div class="card-description">
                Cadastre novos alunos, atualize matrículas, consulte informações e remova cadastros.
            </div>
            <div class="card-badge">Total: {{ $totalAlunos }} aluno(s)</div>
            <a href="{{ route('admin.alunos') }}" class="hub-btn btn-primary">Acessar Alunos</a>
        </div>

        <!-- Card de Cursos -->
        <div class="hub-card cursos">
            <div class="card-icon">
                <i class="material-icons">class</i>
            </div>
            <div class="card-title">Cursos</div>
            <div class="card-description">
                Gerencie os cursos oferecidos, adicione novas turmas e altere informações acadêmicas.
            </div>
            <div class="card-badge">Total: {{ $totalCursos }} curso(s)</div>
            <a href="{{ route('admin.cursos') }}" class="hub-btn btn-secondary">Acessar Cursos</a>
        </div>
    </div>
</div>
@endsection

<script src="{{ asset('js/cursos-api.js') }}"></script>