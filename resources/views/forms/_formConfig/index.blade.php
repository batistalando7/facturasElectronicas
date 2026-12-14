<div class="mb-5">
    <div class="wd-100 ht-100 position-relative overflow-hidden border border-gray-2 rounded">
        @if (isset($setting->logo))
            <img src="{{ asset('storage/' . $setting->logo) }}" class="upload-pic img-fluid rounded h-100 w-100"
                alt="">
        @endif
        {{-- <div
            class="position-absolute start-50 top-50 end-0 bottom-0 translate-middle h-100 w-100 hstack align-items-center justify-content-center c-pointer upload-button">
            <i class="feather feather-camera" aria-hidden="true"></i>
        </div>
        <input class="file-upload" type="file" accept="image/*"> --}}
    </div>
</div>
<div class="mb-5">
    <label class="form-label">Nome</label>
    <input type="text" class="form-control" name="name" value="{{ old('name', $setting->name ?? '') }}">
    <small class="form-text text-muted">Nome da empresa [Ex: WRAPCODERS]</small>
</div>
<div class="mb-5">
    <label class="form-label">E-mail</label>
    <input type="email" class="form-control" name="email" value="{{ old('email', $setting->email ?? '') }}">
    <small class="form-text text-muted">E-mail da empresa [Ex: contato@wrapcoders.com]</small>
</div>
<div class="mb-5">
    <label class="form-label">Domínio</label>
    <input type="text" class="form-control" name="domain" value="{{ old('domain', $setting->domain ?? '') }}">
    <small class="form-text text-muted">Domínio da empresa [Ex: https://wrapcoders.com]</small>
</div>
<div class="mb-5">
    <label class="form-label">Endereço</label>
    <input type="text" class="form-control" name="address" value="{{ old('address', $setting->address ?? '') }}">
    <small class="form-text text-muted">Endereço da empresa [Ex: 708 Heavner Court]</small>
</div>
<div class="mb-5">
    <div class="input-group">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown"
            aria-expanded="false" id="selected_code" style="height: calc(3.5rem + 5px);">
            Selecione o Código
        </button>
        <ul class="dropdown-menu" id="phone_code_menu" style="max-height: 30em; overflow-y: auto;"></ul>
        <input type="text" name="phone" id="mobile" class="form-control" placeholder="Telefone" maxlength="16"
            value="{{ old('phone', $setting->phone ?? '') }}">
        <input type="hidden" name="phoneCode" id="phoneCode" value="{{ old('phoneCode', $setting->phoneCode ?? '') }}">
    </div>
    <small class="form-text text-muted">Phone [Ex: +1 (375) 2589 654]</small>
</div>
<div class="mb-5">
    <label class="form-label">Logo</label>
    <input type="file" class="form-control" name="logo" value="{{ old('logo', $setting->logo ?? '') }}">
    <small class="form-text text-muted"> Logo da Empresa [Ex: https://wrapcoders.com/logo.png]</small>
</div>
<div class="mb-5">
    @include('components.button', ['data' => $setting ?? null])
</div>
