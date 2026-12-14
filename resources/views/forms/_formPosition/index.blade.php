<div class="mb-3">
    <div class="form-floating">
        <input type="text" name="name" class="form-control" id="name" placeholder=""
            value="{{ old('name', $position->name ?? '') }}">
        <label for="name">Adicionar novo cargo</label>
    </div>
</div>

<div class="mb-3">
    <div class="form-floating">
        <textarea name="description" class="form-control" id="description" placeholder="" style="height: 100px;">{{ old('description', $position->description ?? '') }}</textarea>
        <label for="description">Descrição do Cargo</label>
    </div>
</div>

<div class="d-grid gap-2 col-6 mx-auto mt-4">
    @include('components.button', ['data' => $position ?? null])
</div>
