<x-layouts::app :title="__('Editar categoria')">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 700px">
        <div class="card-header bg-white"><h1 class="h4 mb-0">Editar categoria</h1></div>
        <div class="card-body">
            <form method="POST" action="{{ route('categorias.update', $categoria) }}">@csrf @method('PUT')@include('categorias.form')
                <button class="btn sweet-wine-primary" type="submit">Salvar alterações</button>
                <a class="btn btn-outline-secondary" href="{{ route('categorias.index') }}">Cancelar</a>
            </form>
        </div>
    </div>
</x-layouts::app>