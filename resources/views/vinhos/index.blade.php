<x-layouts::app :title="__('Vinhos')">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3"><div><h1 class="h4 mb-1">Vinhos</h1><p class="text-secondary mb-0">Cadastro com fornecedor e tipo associados.</p></div><a class="btn sweet-wine-primary" href="{{ route('vinhos.create') }}">Novo vinho</a></div>
        <div class="card-body">
            <form method="GET" action="{{ route('vinhos.index') }}" class="row g-2 mb-3"><div class="col-md-6"><input class="form-control" name="pesquisa" value="{{ request('pesquisa') }}" placeholder="Pesquisar vinho ou nacionalidade"></div><div class="col-md-auto"><button class="btn btn-outline-secondary" type="submit">Pesquisar</button></div></form>
            <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Nome</th><th>Tipo</th><th>Fornecedor</th><th class="text-end">Ações</th></tr></thead><tbody>
            @forelse ($vinhos as $vinho)
                <tr><td>{{ $vinho->nomeVinho }}</td><td>{{ $vinho->tipoVinho?->nomeTipo ?? '-' }}</td><td>{{ $vinho->fornecedor?->nomeFantasia ?? '-' }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('vinhos.show', $vinho) }}">Ver</a><a class="btn btn-sm btn-primary" href="{{ route('vinhos.edit', $vinho) }}">Editar</a><form method="POST" action="{{ route('vinhos.destroy', $vinho) }}" class="d-inline confirmar-exclusao">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" type="submit">Excluir</button></form></td></tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Nenhum vinho encontrado.</td></tr>
            @endforelse
            </tbody></table></div>{{ $vinhos->links() }}
        </div>
    </div>
</x-layouts::app>
