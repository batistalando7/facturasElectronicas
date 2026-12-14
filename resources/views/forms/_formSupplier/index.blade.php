<div class="row g-3">
    <div class="col-md-6">
        <div class="form-floating">
            <input type="text" name="name" id="name" class="form-control" placeholder=""
                value="{{ old('name', $supplier->name ?? '') }}" required>
            <label for="name">Nome</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating">
            <input type="text" name="nif" id="nif" class="form-control" placeholder=""
                value="{{ old('nif', $supplier->nif ?? '') }}" required>
            <label for="nif">NIF</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" name="address" id="address" class="form-control" placeholder=""
                value="{{ old('address', $supplier->address ?? '') }}" required>
            <label for="address">Endereço</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" name="site" id="site" class="form-control" placeholder=""
                value="{{ old('site', $supplier->site ?? '') }}">
            <label for="site">Site</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" name="email" id="email" class="form-control" placeholder=""
                value="{{ old('email', $supplier->email ?? '') }}">
            <label for="email">E-mail</label>
        </div>
    </div>
</div>
<div class="d-grid gap-2 col-md-4 mx-auto mt-4">
    @include('components.button', ['data' => $supplier ?? null])
</div>
