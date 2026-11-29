<x-layouts::app :title="__('Países')">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3"><div><h1 class="h4 mb-1">Países</h1><p class="text-secondary mb-0">Cadastro básico de países.</p></div><a class="btn sweet-wine-primary" href="{{ route('paises.create') }}">Novo país</a></div>
        <div class="card-body">
            <form method="GET" action="{{ route('paises.index') }}" class="row g-2 mb-3"><div class="col-md-6"><input class="form-control" name="pesquisa" value="{{ request('pesquisa') }}" placeholder="Pesquisar país ou sigla"></div><div class="col-md-auto"><button class="btn btn-outline-secondary" type="submit">Pesquisar</button></div></form>
            <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Sigla</th><th>Nome</th><th>Estados</th><th class="text-end">Ações</th></tr></thead><tbody>
            @forelse ($paises as $pais)
                <tr><td>{{ $pais->siglaPais }}</td><td>{{ $pais->nomePais }}</td><td>{{ $pais->quantidadeEstados }}</td><td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('paises.edit', $pais) }}">Editar</a><form method="POST" action="{{ route('paises.destroy', $pais) }}" class="d-inline confirmar-exclusao">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" type="submit">Excluir</button></form></td></tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Nenhum país encontrado.</td></tr>
            @endforelse
            </tbody></table></div>{{ $paises->links() }}
        </div>
    </div>
</x-layouts::app>
