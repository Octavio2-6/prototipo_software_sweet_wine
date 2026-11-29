<div class="mb-3">
    <label for="nome" class="form-label">Nome</label>
    <input id="nome" type="text" name="nome" value="{{ old('nome', $categoria->nome ?? '') }}" class="form-control @error('nome') is-invalid @enderror" required maxlength="100">
    @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="descricao" class="form-label">Descrição</label>
    <textarea id="descricao" name="descricao" class="form-control @error('descricao') is-invalid @enderror" required maxlength="1000">{{ old('descricao', $categoria->descricao ?? '') }}</textarea>
    @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>