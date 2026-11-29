<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inicio</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

</head>

<body class="text-light mb-3" style="background-color: #4b042d">

    <div class="container-conteudo">

        @yield('categorias')
        @yield('usuarios')

    </div>
    
</body>
</html>