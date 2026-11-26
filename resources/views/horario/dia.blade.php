{{-- resources/views/carta/index.blade.php --}}
@extends ('layouts.app')

@section('titulo', 'Horario')

{{-- Rellenamos la seccion contenido definida con @yield en la plantilla --}}
@section('contenido')
<h2>Horario del {{ $dia['dia'] }}</h2>
<div>
    <p>Se abre a las {{ $dia['apertura']}} y se cierra a las {{ $dia['cierre']}}</p>
</div>

<h2>Trabajadores del {{ $dia['dia'] }}</h2>
<div>
    <p>
    @foreach ($trabajadores as $t)
    {{ $t }}
    @endforeach
</p>
</div>

@endsection
