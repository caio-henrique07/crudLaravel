<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px;">
    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Nome do Curso *</label>
        <input type="text" name="nome" value="{{ old('nome', $curso->nome ?? '') }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Carga Horária (Horas)</label>
        <input type="number" name="carga_horaria" value="{{ old('carga_horaria', $curso->carga_horaria ?? '') }}" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>

    <div>
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Valor (R$)</label>
        <input type="number" step="0.01" name="valor" value="{{ old('valor', $curso->valor ?? '') }}" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">
    </div>
</div>

<div style="margin-bottom: 20px;">
    <label style="display: block; font-weight: 600; margin-bottom: 6px;">Descrição</label>
    <textarea name="descricao" rows="3" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box;">{{ old('descricao', $curso->descricao ?? '') }}</textarea>
</div>

<div style="margin-bottom: 20px;">
    <label style="display: block; font-weight: 600; margin-bottom: 6px;">Imagem do Curso</label>
    <input type="file" name="arquivo" accept="image/*" style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; box-sizing: border-box;">
</div>

@if(!empty($curso?->imagem))
    <div style="margin-bottom: 20px;">
        <label style="display: block; font-weight: 600; margin-bottom: 6px;">Imagem Atual:</label>
        <img src="{{ asset($curso->imagem) }}" alt="Imagem do Curso" style="width: 120px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
    </div>
@endif

<div style="margin-bottom: 20px;">
    <label style="display: flex; align-items: center; gap: 8px; font-weight: 600; cursor: pointer;">
        <input type="checkbox" name="publicado" value="sim" {{ old('publicado', $curso->publicado ?? '') == 'sim' ? 'checked' : '' }}>
        Publicar este curso?
    </label>
</div>