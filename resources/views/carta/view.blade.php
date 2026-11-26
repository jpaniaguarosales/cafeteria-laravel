{{-- resources/views/carta/index.blade.php --}}
@extends ('layouts.app')

@section('titulo', 'Ficha')

{{-- Rellenamos la seccion contenido definida con @yield en la plantilla --}}
@section('contenido')
<h2>Producto - {{ $producto['nombre'] }}</h2>
<ul>

    <li>{{ $producto['codigo'] }}</li>
    <li>{{ $producto['nombre'] }}</li>
    <li>{{ number_format($producto['precio'], 2, ",", "") }} €



</ul>
@endsection
