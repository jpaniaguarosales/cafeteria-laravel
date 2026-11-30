{{-- resources/views/pedido/index.blade.php --}}
@extends ('layouts.app')

@section('titulo', 'Horario')

{{-- Rellenamos la seccion contenido definida con @yield en la plantilla --}}
@section('contenido')
<h2>Pedido de la cafeteria</h2>
<form method="POST" action="{{ route('pedido.guardar') }}">
    <!-- La funcion route si le pasamos todo nos genera el link de routas
     Vamos a crear una ruta para crear el formulario
     el pedido viene del name que le dado en la ruta -->

    @csrf <!-- Esto es para caparlo, es obligatorio, si no esta hay error 419 -->
    <p>Código <input name="codigo" value="{{ old('codigo') }}"></p>
    <!-- El name y lo que va en los parametros (old(' ')) deben coincidir  -->
    <!-- En una contraseña no pondriamos old porque no quiere que se quede el value
      en el formulario -->

    <!-- Cada campo enseña su mensaje de error de haberlo -->

    @error('codigo')
    <p class="err">  {{ $message }}</p>
    @enderror
    <p>Unidades <input name="unidades" type="number" value="{{ old('unidades') }}"></p>

    @error('unidades')
    <p class="err">{{ $message }}</p>
    @enderror

    <button type="submit">Pedir</button>




</form>

<!-- No hay una vista para la captura de los datos, eso se hara en el controllerlas vistas son para pintar -->
@endsection
