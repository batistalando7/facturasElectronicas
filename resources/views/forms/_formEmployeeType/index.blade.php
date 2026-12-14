<div class="mb-3">
    <div class="form-floating">
        <input type="text" name="name" class="form-control" id="name" placeholder=""
            value="{{ old('name', $employeeType->name ?? '') }}" required>
        <label for="name">Adicionar novo vínculo</label>
    </div>
</div>

<div class="mb-3">
    <div class="form-floating">
        <textarea name="description" class="form-control" id="description" placeholder="" style="height: 100px;">{{ old('description', $employeeType->description ?? '') }}</textarea>
        <label for="description">Descrição do Vínculo</label>
    </div>
</div>

<div class="d-grid gap-2 col-6 mx-auto mt-4">
   @include('components.button', ['data' => $employeeType ?? null])
</div>
