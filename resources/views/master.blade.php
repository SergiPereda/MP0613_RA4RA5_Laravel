<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Films')</title>
</head>
<body>

    @section('header')
        <header>
            <h1>CABECERA DE LA WEB (MASTER)</h1>
            <img src="{{ asset('img/cabecera-pelicula.jpg') }}" alt="Cabecera" class="img-header">
        </header>
    @show

    <main>
        @yield('content')
    </main>

    @section('footer')
        <footer>
            <h1>PIE DE PAGINA (MASTER)</h1>
            <img src="{{ asset('img/images.jpg') }}" alt="Pie de pagina" class="img-footer">
        </footer>
    @show
    
</body>
</html>
