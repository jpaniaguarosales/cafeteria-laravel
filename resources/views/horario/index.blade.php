{{-- resources/views/carta/index.blade.php --}}
@extends ('layouts.app')

@section('titulo', 'Horario')

{{-- Rellenamos la seccion contenido definida con @yield en la plantilla --}}
@section('contenido')
<h2>Horario</h2>
<table border=1>
    @foreach ($horas as $dia => $h)
    <tr>
        <td><a href="{{ route('horario-dia', ['dia' => $dia]) }}">
                {{ $h['dia'] }}</a></td>
        <td>Se abre</td>
        <td>Se cierra</td>

    </tr>
    <tr>
        <td></td>
        <td>{{ $h['apertura'] }}</td>
        <td>{{ $h['cierre'] }}</td>

    </tr>

    @endforeach
</table>
@endsection
