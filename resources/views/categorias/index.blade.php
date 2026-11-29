<x-layouts::app :title="__('Categorias')">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div><h1 class="h4 mb-1">Categorias</h1><p class="text-secondary mb-0">Cadastre e organize categorias de vinho.</p></div>
            <a class="btn sweet-wine-primary" href="{{ route('categorias.create') }}">Nova categoria</a>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('categorias.index') }}" class="row g-2 mb-3">
                <div class="col-md-6"><input class="form-control" name="pesquisa" value="{{ request('pesquisa') }}" placeholder="Pesquisar por nome ou descrição"></div>
                <div class="col-md-auto"><button class="btn btn-outline-secondary" type="submit">Pesquisar</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Nome</th><th>Descrição</th><th class="text-end">Ações</th></tr></thead>
                    <tbody>
                    @forelse ($categorias as $categoria)
                        <tr><td>{{ $categoria->nome }}</td><td>{{ $categoria->descricao }}</td><td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('categorias.show', $categoria) }}">Ver</a>
                            <a class="btn btn-sm btn-primary" href="{{ route('categorias.edit', $categoria) }}">Editar</a>
                            <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" class="d-inline confirmar-exclusao">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" type="submit">Excluir</button></form>
                        </td></tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-secondary py-4">Nenhuma categoria encontrada.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $categorias->links() }}
        </div>
    </div>
</x-layouts::app>
