<x-layouts::app :title="__('Detalhes da categoria')">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 700px">
        <div class="card-header bg-white"><h1 class="h4 mb-0">{{ $categoria->nome }}</h1></div>
        <div class="card-body"><p>{{ $categoria->descricao }}</p>
            <a class="btn sweet-wine-primary" href="{{ route('categorias.edit', $categoria) }}">Editar</a>
            <a class="btn btn-outline-secondary" href="{{ route('categorias.index') }}">Voltar</a>
        </div>
    </div>
</x-layouts::app>