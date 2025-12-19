<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Terrenos;
use Illuminate\Http\Request;

class TerrenosController extends Controller
{
    public function index(Request $request, Proyecto $proyecto)
    {
        $query = $proyecto->terrenos()->newQuery();

        if ($request->filled('numero_terreno')) {
            $query->where('numero_terreno', 'LIKE', '%' . $request->get('numero_terreno') . '%');
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->get('estado'));
        }

        $terrenos = $query->orderBy('numero_terreno')->paginate(12);

        return view('terrenos.index', compact('proyecto', 'terrenos'));
    }

    public function store(Request $request, Proyecto $proyecto)
    {
        $data = $request->validate([
            'numero_terreno' => 'required|string|max:50',
            'area_m2'        => 'required|numeric|min:0',
            'precio_base'    => 'required|string',
            'estado'         => 'required|in:Disponible,Reservado,Vendido,Bloqueado',
            'plano'          => 'nullable|image|max:2048',
        ]);

        $data['precio_base'] = (float) str_replace(['.', ','], ['', '.'], $data['precio_base']);

        if ($request->hasFile('plano')) {
            $data['plano_path'] = $request->file('plano')->store('planos', 'public');
        }

        $data['proyecto_id'] = $proyecto->id_proyecto;

        Terrenos::create($data);

        return redirect()->route('terrenos.index', $proyecto)
            ->with('success', 'Terreno creado correctamente.');
    }

    public function destroy(Terrenos $terreno)
    {
        $proyecto = $terreno->proyecto;
        $terreno->delete();

        return redirect()->route('terrenos.index', $proyecto)
            ->with('success', 'Terreno eliminado.');
    }
}
