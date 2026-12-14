<div class="mb-3">
    <div class="form-floating">
        <input type="text" class="form-control" placeholder="" value="{{ old('title', $statute->title ?? '') }}"
            name="title" id="title" required>
        <label for="title">Título do Estatuto</label>
    </div>
</div>

<div class="mb-3">
    <div class="form-floating">
        <textarea class="form-control" name="description" placeholder="" style="height: 100px;" id="description" rows="5"
            required>{{ old('description', $statute->description ?? '') }}</textarea>
        <label for="description">Descrição</label>
    </div>
</div>

<div class="mb-3">
    <div class="form-floating">
        <input type="file" class="form-control" name="document" id="document">
        <label for="document" style="margin-top: -8px">Documento</label>
        <small>Formato aceito: PDF, JPG, PNG. Tamanho máximo: 2MB.</small>
    </div>
</div>

@if (isset($statute->document))
    <small class="form-text text-muted">
        Arquivo atual: <a href="{{ asset('storage/' . $statute->document) }}" target="_blank">Visualizar</a>
    </small>
@endif

<div class="d-grid gap-2 col-4 mx-auto mt-4">
    @include('components.button', ['data' => $statute ?? null])
</div>
