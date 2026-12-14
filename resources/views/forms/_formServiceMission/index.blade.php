<div class="row g-3">
    <div class="col-md-4 mb-3">
        <div class="form-floating">
            <input type="text" id="employeeSearch" class="form-control" placeholder="">
            <label for="employeeSearch">Buscar Pelo Nome...</label>
        </div>
        <div id="employeeTable" style="display: none;">

            <h5>Participantes Selecionados</h5>
            <table class="table" id="selectedTable" style="display: ">
                <thead>
                    <tr>
                        <th>Funcionário</th>
                        <th>Departamento</th>
                        {{-- <th>Ajus. (Kz)</th> --}}
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div id="employeeList" class="list-group mt-1"></div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="text" name="destiny" class="form-control" id="destiny" placeholder=""
                value="{{ old('destiny', $serviceMission->destiny ?? '') }}">
            <label for="destiny">Destino</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <select type="text" name="vehicleId" id="vehicleId" class="form-select" placeholder=""
                value="{{ old('infrastructureId') }}">
                <option value="">Selecione</option>
                @foreach ($vehicles as $item)
                    <option value="{{ $item->id }}"> {{ $item->plate }} - {{ $item->brand }} {{ $item->model }}
                    </option>
                @endforeach
            </select>
            <label for="vehicleId">Veículo</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <select type="text" name="driverId" id="driverId" class="form-select" placeholder=""
                value="{{ old('infrastructureId') }}">
                <option value="">Selecione</option>
                @foreach ($drivers as $item)
                    <option value="{{ $item->id }}"> {{ $item->name }}</option>
                @endforeach
            </select>
            <label for="driverId">Motorista</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="date" name="startDate" class="form-control" id="startDate"
                value="{{ old('startDate', $serviceMission->startDate ?? '') }}">
            <label for="startDate">Data de Inicio</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating">
            <input type="date" name="endDate" class="form-control" id="endDate"
                value="{{ old('endDate', $serviceMission->endDate ?? '') }}">
            <label for="endDate">Data de Fim (opcional)</label>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-floating">
            <textarea name="description" class="form-control" id="description" cols="30" rows="10">{{ old('description', $serviceMission->description ?? '') }}</textarea>
            <label for="description">Descrição</label>
        </div>
    </div>
</div>

<div class="d-grid gap-2 col-6 mx-auto mt-4">
    @include('components.button', ['data' => $serviceMission ?? null])
</div>

@include('extra._searchEmployee.serviceMission.index')
