<div class="row">
    <h3>Informações sobre o produto</h3>
    <hr>
    <div class="col-md-6 mb-3">
        <div class="form-floating">
            <select type="text" name="infrastructureId" id="infrastructureId" class="form-select {{-- select2 --}}"  placeholder=""
                value="{{ old('infrastructureId') }}" >
                <option value="">Selecione</option>
                @foreach ($infrastructure as $item)
                    <option value="{{ $item->id }}"> {{ $item->name }}</option>
                @endforeach
            </select>
            <label for="infrastructureId">Nome</label>
        </div>
    </div>    
    <div class="col-md-6 mb-3">
        <div class="form-floating">
            <input type="text" name="destiny" id="destiny" class="form-control" placeholder=""
                value="{{ old('destiny') }}" >
            <label for="destiny">Destino</label>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="form-floating">
            <input type="text" name="responsible" id="responsible" class="form-control" placeholder=""
                value="{{ old('responsible') }}"  >
            <label for="responsible">Responsável</label>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="form-floating">
            <input type="number" name="quantity" id="quantity" class="form-control" placeholder=""
                value="{{ old('quantity') }}"  >
            <label for="quantity">Qtd. Inicial em Estoque</label>
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <div class="form-floating">
            <input type="file" name="document" id="document" class="form-control" placeholder="">
            <label for="document">Documento</label>
            <small>Formato aceito: PDF, JPG, PNG. Tamanho máximo: 2MB.</small>
        </div>
    </div>
    <div class="col-md-12 mb-3">
        <div class="form-floating">
            <textarea name="Notes" id="Notes" class="form-control" placeholder="" style="height: 100px;">{{ old('Notes') }}</textarea>
            <label for="Notes">Observações</label>
        </div>
    </div>
</div>
<div class="d-grid gap-2 col-4 mx-auto mt-4">
    <button type="submit" class="btn btn-outline-primary"><i class="fas fa-check-circle me-1"></i> Salvar</button>
</div>
