<x-layouts::app :title="__('Tipos de vinho')">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3"><div><h1 class="h4 mb-1">Tipos de vinho</h1><p class="text-secondary mb-0">Cadastro básico de tipos.</p></div><a class="btn sweet-wine-primary" href="{{ route('tipos-vinho.create') }}">Novo tipo</a></div>
        <div class="card-body">
            <form method="GET" action="{{ route('tipos-vinho.index') }}" class="row g-2 mb-3"><div class="col-md-6"><input class="form-control" name="pesquisa" value="{{ request('pesquisa') }}" placeholder="Pesquisar tipo"></div><div class="col-md-auto"><button class="btn btn-outline-secondary" type="submit">Pesquisar</button></div></form>
            <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Nome</th><th>Descrição</th><th class="text-end">Ações</th></tr></thead><tbody>
            @forelse ($tiposVinho as $tipoVinho)
                <tr><td>{{ $tipoVinho->nomeTipo }}</td><td>{{ $tipoVinho->descricaoTipo }}</td><td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('tipos-vinho.edit', $tipoVinho) }}">Editar</a><form method="POST" action="{{ route('tipos-vinho.destroy', $tipoVinho) }}" class="d-inline confirmar-exclusao">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" type="submit">Excluir</button></form></td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-secondary py-4">Nenhum tipo encontrado.</td></tr>
            @endforelse
            </tbody></table></div>{{ $tiposVinho->links() }}
        </div>
    </div>
</x-layouts::app>
