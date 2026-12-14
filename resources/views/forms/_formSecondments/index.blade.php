<!-- ID do Funcionário-->
<input type="hidden" name="employeeId" id="employeeId" value="{{ $employee->id ?? '' }}">

<!-- Linha 2: Instituição e Documento de Suporte -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="form-floating">
            <input type="text" name="destiny" id="destiny" class="form-control" placeholder=""
                value="{{ old('destiny', $data->destiny ?? '') }}" required>
            <label for="destiny">Destino</label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-floating">
            <input type="date" name="startDate" id="startDate" class="form-control" placeholder=""
                value="{{ old('startDate', $data->startDate ?? '') }}">
            <label for="startDate">Data de Início</label>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-floating">
            <input type="date" name="endDate" id="endDate" class="form-control" placeholder=""
                value="{{ old('endDate', $data->endDate ?? '') }}">
            <label for="endDate">Data de Término</label>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <div class="form-floating">
                <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                <label class="form-label">Documento de Suporte</label>
            </div>
        </div>
    </div>

    <!-- Linha 3: Causa da Transferência -->
    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <div class="form-floating">
                    <textarea name="reason" placeholder="" style="height: 100px;" class="form-control">{{ old('reason', $data->reason ?? '') }}</textarea>
                    <label for="reason">Causa do Destacamento</label>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="d-grid gap-2 col-4 mx-auto mt-4">
            @include('components.button', ['data' => $data ?? null])
        </div>
    </div>
</div>
</div>
