<!-- Linha: Departamento, Especialidade -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="form-floating">
            <select name="departmentId" id="departmentId" class="form-select">
                <option value="" selected>Selecione</option>
                @foreach ($departments as $department)
                    <option value="{{ old('departmentId') ?? $department->id }}"
                        {{ old('departmentId') == $department->id ? 'selected' : '' }}>
                        {{ $department->title . ' - ' . $department->description ?? '' }}
                    </option>
                @endforeach
            </select>
            <label for="departmentId">Departamento</label>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating">
            <select name="internshipType" id="internshipType" class="form-select" required>
                <option value="">Selecione</option>
                @foreach ($internshipTypes as $internshipType)
                    <option value="{{ $internshipType }}"
                        {{ old('internshipType') == $internshipType ? 'selected' : '' }}>
                        {{ $internshipType }}
                    </option>
                @endforeach
            </select>
            <label for="internshipType">Tipo de Estágio</label>
            @error('internshipType')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<!-- Linha: Nome Completo e Email -->
<div class="row g-3 mt-3">
    <div class="col-md-6">
        <div class="form-floating">
            <input type="text" name="name" id="name" class="form-control" placeholder=""
                value="{{ old('name') }}">
            <label for="name">Nome Completo</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating">
            <input type="email" name="email" id="email" class="form-control" placeholder=""
                value="{{ old('email') }}">
            <label for="email">Email</label>
        </div>
    </div>
</div>

<!-- Linha: Endereço e Telefone -->
<div class="row g-3 mt-3">
    <div class="col-md-6">
        <div class="form-floating">
            <input type="text" name="address" id="address" class="form-control" placeholder=""
                value="{{ old('address') }}">
            <label for="address">Endereço</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="input-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown"
                aria-expanded="false" id="selected_code" style="height: calc(3.5rem + 5px);">
                Selecione o Código
            </button>
            <ul class="dropdown-menu" id="phone_code_menu" style="max-height: 30em; overflow-y: auto;">
            </ul>
            <input type="text" name="mobile" id="mobile" class="form-control" placeholder="Telefone"
                maxlength="16" value="{{ old('mobile') }}">
            <input type="hidden" name="phoneCode" id="phoneCode" value="{{ old('phoneCode') }}">
        </div>
    </div>
</div>

<!-- Linha: Bilhete de Identidade e Data de Nascimento -->
<div class="row g-3 mt-3">
    <div class="col-md-6">
        <div class="form-floating">
            <input type="text" name="bi" id="bi" class="form-control" placeholder=""
                value="{{ old('bi') }}">
            <label for="bi">Bilhete de Identidade</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating">
            <input type="date" name="birth_date" id="birth_date" class="form-control" placeholder=""
                value="{{ old('birth_date') }}" max="{{ date('Y-m-d') }}"
                min="{{ \Carbon\Carbon::now()->subYears(120)->format('Y-m-d') }}">
            <label for="birth_date">Data de Nascimento</label>
        </div>
    </div>
</div>

<!-- Linha: Nacionalidade e Gênero -->
<div class="row g-3 mt-3">
    <div class="col-md-6">
        <div class="form-floating">
            <select name="nationality" id="nationality" class="form-select">
                <option value="">Selecione seu país</option>
                @foreach ($countries ?? [] as $country)
                    <option value="{{ $country['name'] }}"
                        {{ old('nationality', $employee->nationality ?? '') == $country['name'] ? 'selected' : '' }}>
                        {{ $country['name'] }}
                    </option>
                @endforeach
            </select>
            <label for="nationality">Nacionalidade</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating">
            <select name="gender" id="gender" class="form-select">
                <option value="" selected>Selecione</option>
                <option value="Masculino" @if (old('gender') == 'Masculino') selected @endif>Masculino</option>
                <option value="Feminino" @if (old('gender') == 'Feminino') selected @endif>
                    Feminino</option>
            </select>
            <label for="gender">Gênero</label>
        </div>
    </div>
</div>

<!-- Novos campos: Início do Estágio, Fim do Estágio, Instituição -->
<div class="row g-3 mt-3">
    <div class="col-md-4">
        <div class="form-floating">
            <input type="date" name="internshipStart" id="internshipStart" class="form-control" placeholder=""
                value="{{ old('internshipStart') }}">
            <label for="internshipStart">Início do Estágio</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="date" name="internshipEnd" id="internshipEnd" class="form-control" placeholder=""
                value="{{ old('internshipEnd') }}" readonly required>
            <label for="internshipEnd">Fim do Estágio</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" name="institution" id="institution" class="form-control" placeholder=""
                value="{{ old('institution') }}">
            <label for="institution">Instituição de Origem</label>
        </div>
    </div>
</div>

<!-- Botão de envio -->
<div class="d-grid gap-2 col-6 mx-auto mt-4">
    @include('components.button', ['data' => $intern ?? null])
</div>

@push('scripts')
    <script>
        const countries = @json($countries ?? []);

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
            const startInput = document.getElementById('internshipStart');
            const typeInput = document.getElementById('internshipType');
            const endInput = document.getElementById('internshipEnd');

            function calcularDataFim() {
                let startValue = startInput.value;
                let typeValue = typeInput.value;

                if (!startValue || !typeValue) return;

                let needed = parseInt(typeValue.split(' ')[0]);
                let date = new Date(startValue);
                let count = 0;

                while (count < needed) {
                    date.setDate(date.getDate() + 1);

                    let day = date.getDay();
                    if (day === 0 || day === 6) continue; // domingo=0, sábado=6

                    count++;
                }

                // Ajustar se cair no fim de semana
                if (date.getDay() === 6) date.setDate(date.getDate() + 2);
                if (date.getDay() === 0) date.setDate(date.getDate() + 1);

                // formatar YYYY-MM-DD
                let formatted = date.toISOString().split('T')[0];
                endInput.value = formatted;
            }

            startInput.addEventListener('change', calcularDataFim);
            typeInput.addEventListener('change', calcularDataFim);
        });
    </script>
@endpush
