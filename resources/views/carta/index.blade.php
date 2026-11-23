
{{-- resources/views/carta/index.blade.php --}}
<h1>Carta</h1>
<ul>
    @foreach ($productos as $producto)
    <li>
        {{ $producto['codigo'] }}
        - {{ $producto['nombre'] }}
        - {{ number_format($producto['precio'], 2, ",", "") }} €
    </li>
    @endforeach
</ul>
