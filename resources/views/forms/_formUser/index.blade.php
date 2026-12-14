@php
    //carregar role do funcionarios
    $roles = ['admin', 'departmentHead', 'employee'];
@endphp
<div class="text-center mb-4" id="employeePhotoContainer" style="display: none;">
    <img id="employeePhoto" src="" alt="Foto atual" class="rounded-circle shadow"
        style="width: 150px; height: 150px; object-fit: cover;">
    <p class="text-muted mt-2"><small>Foto atual do funcionário vinculado</small></p>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="form-floating">
            <select name="employeeId" id="employeeId" class="form-select"
                @if (auth()->user()->role !== 'admin') disabled @endif>
                <option value="{{ $user->employeeId ?? '' }}">
                    {{ $user->employee ?? '' ? $user->employee->name : 'Nenhum funcionário vinculado' }}</option>
                @if (!isset($user->employeeId))
                    @foreach ($employees ?? [] as $item)
                        <option value="{{ $item->id ?? $user->id }}" data-name="{{ $item->name }}"
                            data-email="{{ $item->email }}"
                            {{ $user->employeeId ?? '' == $item->id ? 'selected' : '' }}
                            data-photo="{{ $item->photo ? asset('storage/' . $item->photo) : asset('frontend/images/default.png') }}">
                            {{ $item->id . ' - ' . $item->name ?? ($user->employee ? $user->employee->name : 'Sem funcionário vinculado') }}
                        </option>
                    @endforeach
                @endif
            </select>
            <label for="employeeId">Vincular funcionário</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating">
            <select name="role" id="role" class="form-select" @if (auth()->user()->role !== 'admin') disabled @endif
                required>
                @foreach ($roles as $role)
                    <option value="{{ $role }}"
                        {{ old('role', $user->role ?? '') === $role ? 'selected' : '' }}>
                        {{ ucfirst($role) === 'Admin' ? 'Administrador' : (ucfirst($role) === 'DepartmentHead' ? 'Chefe de Departamento' : 'Funcionário') }}
                    </option>
                @endforeach
            </select>
            <label for="role">Papel *</label>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="form-floating">
            <input type="text" id="name" name="name" class="form-control" value="{{ $user->name ?? '' }}">
            <label>Nome do Funcionário</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating">
            <input type="email" name="email" id="email" class="form-control" placeholder=" "
                value="{{ old('email', $user->email ?? '') }}" required>
            <label for="email">Email *</label>
        </div>
    </div>
</div>

<!-- Campos Diretor -->
<div id="director_fields" style="display: {{ ($user->role ?? '') === 'director' ? 'block' : 'none' }};" class="mb-4">
    <h5 class="text-primary mb-3"><i class="fas fa-crown me-2"></i>Diretor</h5>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="form-floating">
                <textarea name="biography" class="form-control" style="height: 120px;" placeholder=" ">{{ old('biography', $user->biography ?? '') }}</textarea>
                <label>Biografia</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <input type="url" name="linkedin" class="form-control" placeholder=" "
                    value="{{ old('linkedin', $user->linkedin ?? '') }}">
                <label>LinkedIn</label>
            </div>
        </div>
    </div>
</div>

@if (!isset($user))
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="form-floating">
                <input type="password" name="password" class="form-control" value="{{ old('password') }}">
                <label>Nova Senha (deixe vazio para manter)</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-floating">
                <input type="password" name="password_confirmation" class="form-control">
                <label>Confirmar Nova Senha</label>
            </div>
        </div>
    </div>
@endif

<div class="d-grid gap-2 col-6 mx-auto">
    @include('components.button', ['data' => $user ?? null])
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const employeeSelect = document.getElementById("employeeId");
        const nameInput = document.getElementById("name");
        const emailInput = document.getElementById("email");
        const photoContainer = document.getElementById("employeePhotoContainer");
        const photoImg = document.getElementById("employeePhoto");

        function loadEmployeeData() {

            const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];

            if (employeeSelect.value !== "") {

                // Preencher nome e email
                nameInput.value = selectedOption.dataset.name || "{!! old('name', $user->name ?? '') !!}";
                emailInput.value = selectedOption.dataset.email || "{!! old('email', $user->email ?? '') !!}";

                // Bloquear edição
                nameInput.setAttribute("readonly", true);
                emailInput.setAttribute("readonly", true);

                // Mostrar foto
                if (selectedOption.dataset.photo) {
                    photoImg.src = selectedOption.dataset.photo;
                    photoContainer.style.display = "block";
                } else {
                    photoImg.src = "{!! asset('storage/' . ($user->employee->photo ?? '')) !!}";
                    if (photoImg.src) {
                        photoContainer.style.display = "block";
                    } else {
                        photoContainer.style.display = "none";
                    }
                }

            } else {

                // Limpar campos
                nameInput.value = "{!! old('name', $user->name ?? '') !!}";
                emailInput.value = "{!! old('email', $user->email ?? '') !!}";

                if (nameInput.value === "" && emailInput.value === "") {
                    // Permitir edição
                    nameInput.removeAttribute("readonly");
                    emailInput.removeAttribute("readonly");

                    // Esconder foto
                    photoContainer.style.display = "none";

                }
            }
        }

        // Quando mudar seleção
        employeeSelect.addEventListener("change", loadEmployeeData);

        // Caso esteja editando e já exista selecionado
        loadEmployeeData();
    });
</script>
