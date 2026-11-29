<x-layouts::app :title="__('Dashboard')">
    <div class="text-light mb-4">
        <h1 class="h3 fw-bold">Painel Sweet Wine</h1>
        <p class="mb-0">Resumo dos cadastros da adega.</p>
    </div>

    <div class="row g-3">
        <div class="col-sm-6 col-xl-3">
            <a class="card text-decoration-none h-100 shadow-sm" href="{{ route('vinhos.index') }}">
                <div class="card-body"><h2 class="h6 text-secondary">Vinhos</h2><p class="display-6 fw-bold text-dark mb-0">{{ $totalVinhos }}</p></div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a class="card text-decoration-none h-100 shadow-sm" href="{{ route('categorias.index') }}">
                <div class="card-body"><h2 class="h6 text-secondary">Categorias</h2><p class="display-6 fw-bold text-dark mb-0">{{ $totalCategorias }}</p></div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a class="card text-decoration-none h-100 shadow-sm" href="{{ route('paises.index') }}">
                <div class="card-body"><h2 class="h6 text-secondary">Países</h2><p class="display-6 fw-bold text-dark mb-0">{{ $totalPaises }}</p></div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a class="card text-decoration-none h-100 shadow-sm" href="{{ route('tipos-vinho.index') }}">
                <div class="card-body"><h2 class="h6 text-secondary">Tipos de vinho</h2><p class="display-6 fw-bold text-dark mb-0">{{ $totalTipos }}</p></div>
            </a>
        </div>
    </div>
</x-layouts::app>
