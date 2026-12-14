<div class="mb-3">
    <div class="form-floating">
        <input type="text" name="name" class="form-control" id="name" placeholder=""
            value="{{ old('name', $role->name ?? '') }}">
        <label for="name">Adicionar nova Função</label>
    </div>
</div>

<div class="mb-3">
    <div class="form-floating">
        <textarea name="description" class="form-control" id="description" placeholder="" style="height: 100px;">{{ old('description', $role->description ?? '') }}</textarea>
        <label for="description">Descrição da Função</label>
    </div>
</div>

<div class="d-grid gap-2 col-md-4 mx-auto mt-4">
    @include('components.button', ['data' => $role ?? null])
</div>
