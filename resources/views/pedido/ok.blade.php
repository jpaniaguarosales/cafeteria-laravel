{{-- resources/views/pedido/ok.blade.php --}}
@extends ('layouts.app')

@section('titulo', 'Horario')

{{-- Rellenamos la seccion contenido definida con @yield en la plantilla --}}
@section('contenido')
<h2>Pedido realizado</h2>
    <p>Pedido de  {{ $pedido['unidades'] }}, unidades realizado</p>
    <p>Producto: {{ $pedido['codigo'] }}
@endsection
