@extends('layouts.app')

@section('content')

<h2>Registrar Producto</h2>

<form method="POST" action="{{ url('/productos') }}">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre">
    <br><br>

    <textarea name="descripcion" placeholder="Descripción"></textarea>
    <br><br>

    <input type="number" step="0.01" name="precio" placeholder="Precio">
    <br><br>

    <button type="submit">Guardar</button>
</form>

@endsection