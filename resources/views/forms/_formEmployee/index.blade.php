<!-- Linha: Departamento, Cargo, Especialidade e Tipo -->
<div class="row g-3">
    <div class="col-md-2">
        <div class="form-floating">
            <select name="departmentId" id="depart" class="form-select"
                {{ isset($employee->departmentId) ? 'readonly' : '' }}>

                <option value="">Selecione</option>

                @foreach ($departments as $item)
                    <option value="{{ $item->id }}"
                        {{ ($employee->departmentId ?? old('departmentId')) == $item->id ? 'selected' : '' }}>
                        {{ $item->title }}
                    </option>
                @endforeach
            </select>
            <label for="depart">Departamento</label>
        </div>
    </div>

    <div class="col-md-2">
        <div class="form-floating">
            <select name="positionId" id="positionId" class="form-select"
                {{ isset($employee->positionId) ? 'readonly' : '' }}>
                <option value="" selected>Nenhum</option>
                @foreach ($positions as $item)
                    <option value="{{ $item->id }}"
                        {{ ($employee->positionId ?? old('positionId')) == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
            <label for="positionId">Cargo</label>
        </div>
    </div>

    <div class="col-md-2">
        <div class="form-floating">
            <select name="roleId" id="roleId" class="form-select">
                <option value="" selected>Selecione</option>
                @foreach ($roles as $item)
                    <option value="{{ $item->id }}"
                        {{ ($employee->roleId ?? old('roleId')) == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
            <label for="roleId">Função</label>
        </div>
    </div>

    <div class="col-md-2">
        <div class="form-floating">
            <select name="specialtyId" id="specialtyId" class="form-select" {{-- {{ isset($employee->specialtyId) ? 'disabled' : '' }} --}}>
                <option value="" selected>Selecione</option>
                @foreach ($specialties as $item)
                    <option value="{{ $item->id }}"
                        {{ ($employee->specialtyId ?? old('specialtyId')) == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
            <label for="specialtyId">Especialidade</label>
        </div>
    </div>

    <div class="col-md-2">
        <div class="form-floating">
            <select name="employeeTypeId" id="employeeTypeId" class="form-select" {{-- {{ isset($employee->employeeTypeId) ? 'disabled' : '' }} --}}>
                <option value="" selected>Selecione</option>
                @foreach ($employeeTypes as $item)
                    <option value="{{ $item->id }}"
                        {{ ($employee->employeeTypeId ?? old('employeeTypeId')) == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
            <label for="employeeTypeId">Vínculo</label>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-floating">
            <select name="employeeCategoryId" id="employeeCategoryId" class="form-select" {{-- {{ isset($employee->employeeCategoryId) ? 'disabled' : '' }} --}}>
                <option value="" selected>Selecione</option>
                @foreach ($employeeCategories as $item)
                    <option value="{{ $item->id }}"
                        {{ ($employee->employeeCategoryId ?? old('employeeCategoryId')) == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
            <label for="employeeCategoryId">Categoria</label>
        </div>
    </div>

    <div class="col-md-2">
        <div class="form-floating">
            <select name="courseId" id="courseId" class="form-select">
                <option value="" selected>Selecione</option>
                @foreach ($courses as $item)
                    <option value="{{ $item->id }}"
                        {{ ($employee->courseId ?? old('courseId')) == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
            <label for="courseId">Curso</label>
        </div>
    </div>

    {{-- data de nascimento --}}
    <div class="col-md-2">
        <div class="form-floating">
            <input type="date" name="birth_date" id="birth_date" class="form-control"
                value="{{ old('birth_date', $employee->birth_date ?? '') }}" max="{{ date('Y-m-d') }}"
                min="{{ \Carbon\Carbon::now()->subYears(120)->format('Y-m-d') }}">
            <label for="birth_date">Data de Nascimento</label>
        </div>
    </div>
    {{-- data de ingresso --}}
    <div class="col-md-2">
        <div class="form-floating">
            <input type="date" name="entry_date" id="entry_date" class="form-control"
                value="{{ old('entry_date', $employee->entry_date ?? '') }}">
            <label for="entry_date">Data de Ingresso</label>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-floating">
            <select name="nationality" id="nationality" class="form-select">
                <option value="">Selecione seu país</option>
                @foreach ($countries ?? [] as $country)
                    <option value="{{ $country['name'] }}" {{ old('nationality', $employee->nationality ?? '') == $country['name'] ? 'selected' : '' }}>
                        {{ $country['name'] }}
                    </option>
                @endforeach
            </select>
            <label for="nationality">Nacionalidade</label>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-floating">
            <select name="gender" id="gender" class="form-select">
                <option value="" {{ old('gender', $employee->gender ?? '') == '' ? 'selected' : '' }}>Selecione
                </option>
                <option value="Masculino"
                    {{ old('gender', $employee->gender ?? '') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                <option value="Feminino" {{ old('gender', $employee->gender ?? '') == 'Feminino' ? 'selected' : '' }}>
                    Feminino</option>
            </select>
            <label for="gender">Gênero</label>
        </div>
    </div>

    <div class="col-md-2">
        <div class="form-floating">
            <input type="text" name="academicLevel" id="academicLevel" class="form-control" placeholder=""
                value="{{ old('academicLevel', $employee->academicLevel ?? '') }}">
            <label for="academicLevel">Nível Acadêmico</label>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" name="name" id="name" class="form-control" placeholder=""
                value="{{ old('name', $employee->name ?? '') }}">
            <label for="name">Nome Completo</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" name="email" id="email" class="form-control" placeholder=""
                value="{{ old('email', $employee->email ?? '') }}">
            <label for="email">Email</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <div class="form-floating">
                <input type="text" name="address" id="address" class="form-control" placeholder=""
                    value="{{ old('address', $employee->address ?? '') }}">
                <label for="address">Endereço</label>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="input-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown"
                aria-expanded="false" id="selected_code" style="height: calc(3.5rem + 5px);">
                Selecione o Código
            </button>
            <ul class="dropdown-menu" id="phone_code_menu" style="max-height: 30em; overflow-y: auto;"></ul>
            <input type="text" name="mobile" id="mobile" class="form-control" placeholder="Telefone"
                maxlength="16" value="{{ old('mobile', $employee->mobile ?? '') }}">
            <input type="hidden" name="phoneCode" id="phoneCode"
                value="{{ old('phoneCode', $employee->phoneCode ?? '') }}">
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-floating">
            <input type="text" name="iban" id="iban" class="form-control" placeholder=""
                value="AO06{{ old('iban', $employee->iban ?? '') ? substr(old('iban', $employee->iban ?? ''), 4) : '' }}"
                maxlength="25" pattern="AO06[0-9]{21}" title="O IBAN deve começar por AO06 seguido de 21 dígitos.">
            <label for="iban">IBAN</label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-floating">
            <input type="text" name="biNumber" id="biNumber" class="form-control" placeholder=""
                value="{{ old('biNumber', $employee->biNumber ?? '') }}">
            <label for="biNumber">Nº BI ou Passaporte</label>
        </div>

    </div>

    <div class="col-md-3">
        <div class="form-floating">
            <input type="text" name="processNumber" id="processNumber" class="form-control" placeholder=""
                value="{{ old('processNumber', $employee->processNumber ?? '') }}">
            <label for="processNumber">Número do Processo / NIP</label>
        </div>

    </div>
    <div class="col-md-12">
        <div class="form-floating">
            <input type="file" name="biPhoto" id="biPhoto" class="form-control">
            <label for="biPhoto">Cópia do BI / Passaporte</label>
        </div>
        <small>Formato aceito: PDF, JPG, PNG. Tamanho máximo: 2MB.</small>
        @isset($employee->biPhoto)
            <small class="text-success">Arquivo atual: <a
                    href="{{ asset('frontend/images/biPhotos/' . $employee->biPhoto) }}" target="_blank">Ver</a></small>
        @endisset
    </div>
    <div class="col-md-12">
        <div class="form-floating">
            <input type="file" name="photo" id="photo" class="form-control">
            <label for="photo">Fotografia</label>
        </div>
        <small>Formato aceito: JPEG, JPG, PNG. Tamanho máximo: 2MB.</small>
    </div>
    <div class="col-md-12">
        <div class="form-floating" id="driveLicenseWrapper" style="display:none;">
            <input type="file" name="driveLicense" id="driveLicense" class="form-control ">
            <label for="driveLicense">Carta de Condução</label>
        </div>

    </div>
</div>

<!-- Botão -->
<div class="d-grid gap-2 col-6 mx-auto mt-4">
    @include('components.button', ['data' => $employee ?? null])
</div>

{{-- script da carta de condução --}}
<script>
    const countries = @json(($countries ?? []));

    // Menu de códigos telefônicos
    const phoneCodeMenu = document.getElementById('phone_code_menu');

    if (phoneCodeMenu) {
        countries.forEach(country => {

            if (!country.code) return;

            const li = document.createElement('li');

            li.innerHTML = `
                    <a href="#" class="dropdown-item"
                        data-code="${country.code}">
                        ${country.flag} ${country.name} (${country.code})
                    </a>
                `;

            li.querySelector('a').addEventListener('click', function(e) {
                e.preventDefault();

                document.getElementById('selected_code').textContent = this.dataset.code;
                document.getElementById('phoneCode').value = this.dataset.code;
            });

            phoneCodeMenu.appendChild(li);

        });
    }
    
    document.addEventListener('DOMContentLoaded', function() {

        const roleSelect = document.getElementById('roleId');
        const driveLicenseField = document.getElementById('driveLicenseWrapper');

        function toggleDriveLicense() {
            // pega o texto da opção selecionada
            const selectedText = roleSelect.options[roleSelect.selectedIndex].text.trim().toLowerCase();

            if (selectedText === 'motorista') {
                driveLicenseField.style.display = 'block';
            } else {
                driveLicenseField.style.display = 'none';
            }
        }

        // executa ao mudar
        roleSelect.addEventListener('change', toggleDriveLicense);

        // executa ao carregar página (modo edição)
        toggleDriveLicense();
    });
</script>
