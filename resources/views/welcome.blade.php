@extends('master')

@section('title','Welcome')

@section('content')

    <h1 class="mt-4">Lista de Peliculas</h1>
    <ul>
        <li><a href=/filmout/oldFilms>Pelis antiguas</a></li>
        <li><a href=/filmout/newFilms>Pelis nuevas</a></li>
        <li><a href=/filmout/films>Todas las pelis</a></li>
        <li><a href=/filmout/filmsYear>Pelis por año</a></li>
        <li><a href=/filmout/filmsGenre>Pelis por género</a></li>
        <li><a href=/filmout/sortFilms>Pelis ordenadas por año</a></li>
        <li><a href=/filmout/countFilms>Número de pelis</a></li>
    </ul>

    <h1 class="mt-4">Añadir pelicula</h1>
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('createFilm') }}" method="POST">
        @csrf
        Nombre <input type="text" name="name" required><br>
        Año <input type="number" name="year" required><br>
        Genero <input type="text" name="genre" required><br>
        Pais <input type="text" name="country" required><br>
        Duración <input type="text" name="duration" required><br>
        Imagen URL <input type="text" name="img_url" required><br>
        <button type="submit">Enviar</button>
    </form>
        
    <!-- Add Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Include any additional HTML or Blade directives here -->

@endsection