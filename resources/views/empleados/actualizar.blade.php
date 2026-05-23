<form method="POST" action="{{ route('empleados.update', $empleado) }}">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="{{ $empleado->nombre }}">
    </div>
    <div class="form-group">
        <label for="cargo">Cargo</label>
        <input type="text" id="cargo" name="cargo" value="{{ $empleado->cargo }}">
    </div>
    <div class="form-group">
        <label for="salario">Salario</label>
        <input type="number" id="salario" name="salario" value="{{ $empleado->salario }}">
    </div>
    <div class="form-group">
        <label for="fecha_contratacion">Fecha de contratacion</label>
        <input type="date" id="fecha_contratacion" name="fecha_contratacion" value="{{ $empleado->fecha_contratacion }}">
    </div>
    <button class="form-control" type="submit">Actualizar</button>
</form>