<nav class="navbar">
    <div class="navbar-container">
        <a href="{{ route('admin.index') }}" class="navbar-brand">
            <i class="material-icons">school</i> Projeto Cursos
        </a>
        <ul class="navbar-menu hide-on-mobile">
            <li><a href="{{ route('admin.index') }}" class="navbar-link">Home</a></li>
            <li><a href="{{ route('admin.cursos') }}" class="navbar-link">Cursos</a></li>
            <li><a href="{{ route('admin.alunos') }}" class="navbar-link">Alunos</a></li>
        </ul>
        <button class="mobile-toggle" onclick="toggleMenu()">
            <i class="material-icons">menu</i>
        </button>
    </div>
    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('admin.index') }}" class="navbar-link">Home</a>
        <a href="{{ route('admin.cursos') }}" class="navbar-link">Cursos</a>
        <a href="{{ route('admin.alunos') }}" class="navbar-link">Alunos</a>
    </div>
</nav>