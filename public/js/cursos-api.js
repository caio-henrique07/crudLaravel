const API_URL = '/api/cursos';

// 1. Listar Cursos
async function carregarCursos() {
    try {
        const res = await fetch(API_URL);
        const cursos = await res.json();
        
        cursos.forEach(curso => {
            console.log(`Curso: ${curso.nome}`);
            console.log(`Alunos Matriculados:`, curso.alunos);
        });
    } catch (erro) {
        console.error('Erro ao buscar cursos:', erro);
    }
}

// 2. Criar Novo Curso (usando FormData para suportar arquivo/imagem)
async function criarCurso(formElement) {
    const formData = new FormData(formElement);

    try {
        const res = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Accept': 'application/json'
            },
            body: formData
        });

        if (res.status === 201) {
            const novoCurso = await res.json();
            alert(`Curso "${novoCurso.nome}" criado com sucesso!`);
        } else {
            const erro = await res.json();
            console.error('Erro de validação:', erro);
        }
    } catch (erro) {
        console.error('Erro na requisição:', erro);
    }
}

// 3. Excluir Curso
async function deletarCurso(id) {
    if (!confirm('Deseja excluir este curso?')) return;

    try {
        const res = await fetch(`${API_URL}/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json'
            }
        });

        const resposta = await res.json();
        alert(resposta.mensagem);
    } catch (erro) {
        console.error('Erro ao excluir:', erro);
    }
}