@extends('layouts.app')

@section('content')

<h2>Lista de Productos</h2>

@foreach($productos as $producto)
<div class="card">
    <h3>{{ $producto->nombre }}</h3>
    <p>{{ $producto->descripcion }}</p>
    <strong>${{ $producto->precio }}</strong>

    <br><br>

    <a href="/productos/{{ $producto->id }}/edit">Editar</a>

    <form action="/productos/{{ $producto->id }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button>Eliminar</button>
    </form>
</div>
@endforeach

@endsection
