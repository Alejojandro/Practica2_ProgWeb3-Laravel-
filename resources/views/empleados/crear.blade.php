@extends('layouts.app')
@section('content')
<h2>Ingrese un Nuevo Empleado</h2>
<form method="POST" action="{{ route('empleados.store') }}">
    @csrf
    <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre">
    </div>
    <div class="form-group">
        <label for="cargo">Cargo</label>
        <input type="text" id="cargo" name="cargo">
    </div>
    <div class="form-group">
        <label for="salario">Salario</label>
        <input type="number" id="salario" name="salario">
    </div>
    <div class="form-group">
        <label for="fecha_contratacion">Fecha de contratacion</label>
        <input type="date" id="fecha_contratacion" name="fecha_contratacion">
    </div>
    <button class="form-control" type="submit">Guardar</button>
</form>
@if (session('succes'))
<div class="alert alert-success" role="alert">
    {{ session('success') }}
</div>
@endif
@endsection