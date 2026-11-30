{{-- resources/views/pedido/index.blade.php --}}
@extends ('layouts.app')

@section('titulo', 'Horario')

{{-- Rellenamos la seccion contenido definida con @yield en la plantilla --}}
@section('contenido')
<h2>Pedido de la cafeteria</h2>
<form method="POST" action="{{ route('pedido.guardar') }}">

    @csrf
    <p>Código <input name="codigo" value="{{ old('codigo') }}"></p>
    <p>Unidades <input name="unidades" type="number" value="{{ old('unidades') }}"></p>
    <button type="submit">Pedir</button>


</form>
@endsection
