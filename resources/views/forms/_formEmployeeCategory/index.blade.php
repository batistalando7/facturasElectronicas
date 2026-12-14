<div class="mb-3">
    <div class="form-floating">
        <input type="text" name="name" class="form-control" id="name" placeholder=""
            value="{{ old('name', $employeeCategory->name ?? '') }}">
        <label for="name">Adicionar nova categoria</label>
    </div>
</div>

<div class="mb-3">
    <div class="form-floating">
        <textarea name="description" class="form-control" id="description" placeholder="" style="height: 100px;">{{ old('description', $employeeCategory->description ?? '') }}</textarea>
        <label for="description">Descrição da Categoria</label>
    </div>
</div>

<div class="d-grid gap-2 col-6 mx-auto mt-4">
    @include('components.button', ['data' => $employeeCategory ?? null])
</div>
