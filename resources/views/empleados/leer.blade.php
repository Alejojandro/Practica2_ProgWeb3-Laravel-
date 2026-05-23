@extends('layouts.app')
@section('content')
<h1>Registro de Empleados</h1>
<div class="mt-4">
    <a href="{{ route('empleados.crear') }}" class="btn btn-primary mb-3">+ Agregar un empleado</a>
    <h1>Lista de Empleados</h1>
    <table class="table table-bordered border-primary">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Cargo</th>
                <th>Salario</th>
                <th>Fecha de contratación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($empleados as $emp)
            <tr>
                <td>{{ $emp->id }}</td>
                <td>{{ $emp->nombre }}</td>
                <td>{{ $emp->cargo }}</td>
                <td>{{ $emp->salario }}</td>
                <td>{{ $emp->fecha_contratacion }}</td>
                <td>
                    <a href="{{ route('empleados.edit',$emp->id) }}" class="btn btn-warning">Editar</a>
                    <a href="{{ route('empleados.destroy', $emp->id) }}" class="btn btn-danger">Eliminar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection