<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="sweet-wine-login">
        <main class="container-fluid">
            <div class="row min-vh-100 g-0">
                <section class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center sweet-wine-login-panel">
                    <div class="text-center text-light px-5">
                        <h1 class="display-5 fw-bold mb-3">Sweet Wine</h1>
                        <p class="lead">Organize sua adega, seus vinhos e suas experiências em um só lugar.</p>
                    </div>
                </section>
                <section class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                    <div class="card shadow-lg sweet-wine-login-card border-0">
                        <div class="card-body p-4 p-md-5">
                            {{ $slot }}
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
