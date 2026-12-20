@extends('master')

@section('title','Welcome')

@section('content')

    <h1>{{$title}}</h1>

    @if(empty($films))
        <FONT COLOR="red">No se ha encontrado ninguna película</FONT>
    @else
        <div align="center">
            <p>Número de películas registradas: {{ $films }} </p>
        </div>

    @endif

@endsection