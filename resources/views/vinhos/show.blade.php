<x-layouts::app :title="__('Detalhes do vinho')">
    <div class="card border-0 shadow-sm mx-auto" style="max-width:700px"><div class="card-header bg-white"><h1 class="h4 mb-0">{{ $vinho->nomeVinho }}</h1></div><div class="card-body">
        <dl class="row mb-4"><dt class="col-sm-4">Nacionalidade</dt><dd class="col-sm-8">{{ $vinho->nacionalidadeVinho }}</dd><dt class="col-sm-4">Tipo</dt><dd class="col-sm-8">{{ $vinho->tipoVinho?->nomeTipo ?? '-' }}</dd><dt class="col-sm-4">Fornecedor</dt><dd class="col-sm-8">{{ $vinho->fornecedor?->nomeFantasia ?? '-' }}</dd><dt class="col-sm-4">Validade</dt><dd class="col-sm-8">{{ $vinho->dataValidade->format('d/m/Y') }}</dd></dl>
        <a class="btn sweet-wine-primary" href="{{ route('vinhos.edit', $vinho) }}">Editar</a><a class="btn btn-outline-secondary" href="{{ route('vinhos.index') }}">Voltar</a>
    </div></div>
</x-layouts::app>
