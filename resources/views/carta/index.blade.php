
{{-- resources/views/carta/index.blade.php --}}
@extends ('layouts.app')

@section('titulo', 'Carta')

{{-- Rellenamos la seccion contenido definida con @yield en la plantilla --}}
@section('contenido')
<h2>Carta</h2>
<ul>
    @foreach ($productos as $producto)
    <li>
        {{ $producto['codigo'] }}
        - {{ $producto['nombre'] }}
        - {{ number_format($producto['precio'], 2, ",", "") }} €
    </li>
    @endforeach
</ul>
@endsection
