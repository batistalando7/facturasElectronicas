<!-- Título do Departamento -->
<div class="mb-3">
    <div class="form-floating">
        <input type="text" name="title" class="form-control" id="title" placeholder="" value="{{ old('title', $department->title ?? '') }}">
        <label for="title">Adicionar novo Departamento</label>
    </div>
</div>

<!-- Descrição do Departamento -->
<div class="mb-3">
    <div class="form-floating">
        <textarea name="description" class="form-control" id="description" placeholder="" style="height: 100px;">{{ old('description', $department->description ?? '') }}</textarea>
        <label for="description">Descrição do Departamento</label>
    </div>
</div>

<!-- Botão de envio -->
<div class="d-grid gap-2 col-6 mx-auto mt-4">
  @include('components.button', ['data' => $department ?? null])
</div>
