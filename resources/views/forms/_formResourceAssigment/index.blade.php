
<input type="hidden" name="employeeId" id="employeeId" value="{{ $employee->id ?? '' }}"> 

<div class="mb-3">
    <div class="form-floating">
        <select name="vehicleId" id="vehicleId" class="form-select" required>
            <option value="">-- Selecione o Veículo --</option>
            @foreach ($vehicles as $item)
                <option value="{{ $item->id }}" {{ old('vehicleId') == $item->id ? 'selected' : '' }}>
                    {{ $item->brand }} - {{ $item->model }} -
                    {{ $item->plate }}
                </option>
            @endforeach
        </select>
        <label for="vehicleId">Selecione o Veículo</label>
    </div>
</div>

<div class="row g-2">
    <div class="col-6">
        <div class="form-floating">
            <input type="date" name="start_date" id="start_date" class="form-control"
                value="{{ old('start_date', $resourceAssignment->start_date ?? now()->format('Y-m-d')) }}" required>
            <label for="start_date">Data de Início</label>
        </div>
    </div>
    <div class="col-6">
        <div class="form-floating">
            <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date', $resourceAssignment->end_date ?? '') }}">
            <label for="end_date">Data de Término (opcional)</label>
        </div>
    </div>
</div>
<div class="mb-3 mt-2">
    <div class="form-floating">
        <textarea name="reason" id="reason" placeholder="" style="height: 100px;" class="form-control">{{ old('reason', $resourceAssignment->reason ?? '') }}</textarea>
        <label for="reason">Razão</label>
    </div>
</div>
<div class="d-grid gap-2 col-4 mx-auto mt-4">
    @include('components.button', ['data' => $resourceAssignment ?? null])
</div>
