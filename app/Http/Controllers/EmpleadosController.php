<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleados;

class EmpleadosController extends Controller
{
    public function index() {
        $empleados = Empleados::all(); 
        return view('empleados.leer', compact('empleados')); 
    }
    public function crear(){
        return view('empleados.crear');
    }
    public function store(Request $request){
        $request->validate([
            'nombre'=>'required|string|max:50',
            'cargo'=>'required|string',
            'salario'=>'required|numeric',
            'fecha_contratacion'=>'required|date'
        ]);
        $empleado=new Empleados();
        $empleado->nombre = $request->nombre;
        $empleado->cargo = $request->cargo;
        $empleado->salario = $request->salario;
        $empleado->fecha_contratacion = $request->fecha_contratacion;
        $empleado->save();
        return redirect()->route('empleados.index')->with('success', 'Empleado registrado con éxito');
    }
    public function update(Request $request, Empleados $empleado) {
        $request->validate([
            'nombre'=>'required|string|max:50',
            'cargo'=>'required|string',
            'salario'=>'required|numeric',
            'fecha_contratacion'=>'required|date'
        ]);
        $empleado->update($request->all());
        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado con éxito');
    }
    public function edit(Empleados $empleado){
        return view('empleados.actualizar', compact('empleado'));
    }
    public function destroy(Empleados $empleado) {
    $empleado->delete();
    return redirect()->route('empleados.index')->with('success', 'Empleado eliminado correctamente');
    }

}
