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
        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Cursos (Selecione os cursos do aluno)</label>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px; max-height: 180px; overflow-y: auto; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff;">
            @foreach($cursos as $curso)
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 6px 8px; border-radius: 4px; border: 1px solid #e2e8f0; background: #f8fafc;">
                    <input 
                        type="checkbox" 
                        name="cursos[]" 
                        value="{{ $curso->id }}"
                        @checked(
                            in_array($curso->id, old('cursos', isset($linha) && $linha->relationLoaded('cursos') ? $linha->cursos->pluck('id')->toArray() : []))
                        )
                        style="width: 16px; height: 16px; cursor: pointer;"
                    >
                    <span style="font-size: 14px; color: #334155;">{{ $curso->nome ?? $curso->titulo }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Período</label>
        <select name="periodo" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; box-sizing: border-box;">
            <option value="" disabled {{ empty(old('periodo', $linha->periodo ?? '')) ? 'selected' : '' }}>Selecione o Período</option>
            <option value="Matutino" @selected(old('periodo', $linha->periodo ?? '') == 'Matutino')>Matutino</option>
            <option value="Vespertino" @selected(old('periodo', $linha->periodo ?? '') == 'Vespertino')>Vespertino</option>
            <option value="Noturno" @selected(old('periodo', $linha->periodo ?? '') == 'Noturno')>Noturno</option>
        </select>
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Status</label>
        <select name="status" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; box-sizing: border-box;">
            <option value="" disabled {{ empty(old('status', $linha->status ?? '')) ? 'selected' : '' }}>Selecione o Status</option>
            <option value="Ativo" @selected(old('status', $linha->status ?? '') == 'Ativo')>Ativo</option>
            <option value="Inativo" @selected(old('status', $linha->status ?? '') == 'Inativo')>Inativo</option>
        </select>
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