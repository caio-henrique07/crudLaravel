<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px;">
    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Nome Completo</label>
        <input type="text" name="nome" value="{{ old('nome', $linha->nome ?? '') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">E-mail</label>
        <input type="email" name="email" value="{{ old('email', $linha->email ?? '') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Telefone</label>
        <input type="text" name="telefone" value="{{ old('telefone', $linha->telefone ?? '') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">RA</label>
        <input type="text" name="ra" value="{{ old('ra', $linha->ra ?? '') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Data de Nascimento</label>
        <input type="date" name="data_nascimento" value="{{ old('data_nascimento', $linha->data_nascimento ?? '') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Curso</label>
        <select name="id_curso" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; box-sizing: border-box;">
            <option value="" disabled {{ empty(old('id_curso', $linha->id_curso ?? '')) ? 'selected' : '' }}>Selecione um Curso</option>
            @foreach($cursos as $curso)
                <option value="{{ $curso->id }}" @selected(old('id_curso', $linha->id_curso ?? '') == $curso->id)>
                    {{ $curso->nome ?? $curso->titulo }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Período</label>
        <input type="text" name="periodo" value="{{ old('periodo', $linha->periodo ?? '') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Status</label>
        <input type="text" name="status" value="{{ old('status', $linha->status ?? '') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>
</div>

<div style="margin-bottom: 20px;">
    <label style="display: block; font-weight: 600; margin-bottom: 6px;">Endereço</label>
    <input type="text" name="endereco" value="{{ old('endereco', $linha->endereco ?? '') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
</div>

<div style="margin-bottom: 20px;">
    <label style="display: block; font-weight: 600; margin-bottom: 6px;">Foto do Aluno</label>
    <input type="file" name="imagem" accept="image/*" style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; box-sizing: border-box;">
</div>

@if(!empty($linha?->imagem))
    <div style="margin-bottom: 20px;">
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Foto Atual:</label>
        <img src="{{ asset($linha->imagem) }}" alt="Foto do Aluno" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
    </div>
@endif