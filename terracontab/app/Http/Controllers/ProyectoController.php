<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyectoController extends Controller
{
    // LISTADO + BÚSQUEDA
    public function index(Request $request)
    {
        $query = Proyecto::query();

        if ($request->filled('busqueda')) {
            $busqueda = $request->busqueda;
            $query->where('nombre', 'LIKE', "%{$busqueda}%")
                  ->orWhere('codigo', 'LIKE', "%{$busqueda}%");
        }

        $proyectos = $query->orderBy('fecha_creacion', 'desc')->paginate(10);

        // ✅ carpeta correcta: resources/views/proyectos/index.blade.php
        return view('proyecto.index', compact('proyectos'));
    }

    // FORMULARIO CREAR
    public function create()
    {
        return view('proyecto.create');
    }

    // GUARDAR NUEVO PROYECTO
public function store(Request $request)
{
    $data = $request->validate([
        'nombre'    => 'required|string|max:255',
        'codigo'    => 'required|string|max:50|unique:proyectos,codigo',
        'ubicacion' => 'nullable|string|max:255',
    ]);

    $data['fecha_creacion'] = now(); // ✅ como tu tabla sí tiene este campo

    Proyecto::create($data);

    return redirect('/proyectos')->with('success', 'Proyecto creado correctamente.');
}


    // FORMULARIO EDITAR
    public function edit(Proyecto $proyecto)
    {
        return view('proyecto.edit', compact('proyecto'));
    }

    // ACTUALIZAR PROYECTO
    public function update(Request $request, Proyecto $proyecto)
    {
        $data = $request->validate([
            'nombre'    => 'required|string|max:255',
            'codigo'    => 'required|string|max:50|unique:proyectos,codigo,' . $proyecto->id_proyecto . ',id_proyecto',
            'ubicacion' => 'nullable|string|max:255',
        ]);
        

        $proyecto->update($data);

        return redirect()
            ->route('proyectos.index')
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    // ELIMINAR PROYECTO
public function destroy(Proyecto $proyecto)
{
    return DB::transaction(function () use ($proyecto) {

        $terrenosIds = \App\Models\Terrenos::where('proyecto_id', $proyecto->id_proyecto)
            ->pluck('id_terreno');

        if ($terrenosIds->count() > 0) {
            \App\Models\Contrato::whereIn('id_lote', $terrenosIds)->delete();
        }

        \App\Models\Terrenos::where('proyecto_id', $proyecto->id_proyecto)->delete();

        $proyecto->delete();

        return redirect()->route('proyectos.index')->with('success', 'Proyecto eliminado correctamente.');
    });
}
}
