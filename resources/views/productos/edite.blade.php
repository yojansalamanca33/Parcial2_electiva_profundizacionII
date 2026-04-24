@extends('layouts.app')

@section('content')

<h2>Editar Producto</h2>

<form method="POST" action="/productos/{{ $producto->id }}">
@csrf
@method('PUT')

<input name="nombre" value="{{ $producto->nombre }}"><br><br>
<textarea name="descripcion">{{ $producto->descripcion }}</textarea><br><br>
<input name="precio" value="{{ $producto->precio }}"><br><br>

<button>Actualizar</button>

</form>

@endsection