@if (isset($slot))
    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
        <head>
            @include('partials.head')
        </head>
        <body class="sweet-wine-app">
            <nav class="navbar navbar-expand-lg navbar-dark sweet-wine-navbar">
                <div class="container-fluid">
                    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Sweet Wine</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Alternar navegação">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="menuPrincipal">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('vinhos.*') ? 'active' : '' }}" href="{{ route('vinhos.index') }}">Vinhos</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}" href="{{ route('categorias.index') }}">Categorias</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('paises.*') ? 'active' : '' }}" href="{{ route('paises.index') }}">Países</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('tipos-vinho.*') ? 'active' : '' }}" href="{{ route('tipos-vinho.index') }}">Tipos de vinho</a></li>
                        </ul>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Sair</button>
                        </form>
                    </div>
                </div>
            </nav>

            <main class="container py-4">
                {{ $slot }}
            </main>

            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                @if (session('sucesso'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso',
                        text: @json(session('sucesso')),
                        confirmButtonColor: '#810a64'
                    });
                @endif

                document.querySelectorAll('.confirmar-exclusao').forEach(function (formulario) {
                    formulario.addEventListener('submit', function (evento) {
                        evento.preventDefault();
                        Swal.fire({
                            title: 'Confirmar exclusão?',
                            text: 'Esta ação não poderá ser desfeita.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#810a64',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Excluir',
                            cancelButtonText: 'Cancelar'
                        }).then(function (resultado) {
                            if (resultado.isConfirmed) {
                                formulario.submit();
                            }
                        });
                    });
                });
            </script>
        </body>
    </html>
@else
    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
        <head>
            @include('partials.head')
        </head>
        <body class="sweet-wine-app">
            <main class="container py-4">
                @yield('content')
            </main>
        </body>
    </html>
@endif