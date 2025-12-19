<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Contrato;
use App\Models\Terrenos;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContratoController extends Controller
{
    public function index(Request $request)
    {
        $q = Contrato::with(['cliente', 'terreno.proyecto'])
            ->orderByDesc('fecha_contrato');

        if ($request->filled('busqueda')) {
            $b = $request->get('busqueda');

            $q->where(function ($qq) use ($b) {
                $qq->whereHas('cliente', function ($c) use ($b) {
                    $c->where('nombres', 'like', "%{$b}%")
                      ->orWhere('apellidos', 'like', "%{$b}%")
                      ->orWhere('cedula_ruc', 'like', "%{$b}%");
                })->orWhereHas('terreno', function ($t) use ($b) {
                    $t->where('numero_terreno', 'like', "%{$b}%");
                });
            });
        }

        $contratos = $q->paginate(10)->withQueryString();

        return view('contratos.index', compact('contratos'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombres')->get();
        $terrenos = Terrenos::with('proyecto')
            ->where('estado', 'Disponible')
            ->orderBy('numero_terreno')
            ->get();

        return view('contratos.create', compact('clientes', 'terrenos'));
    }

    public function store(Request $request)

{
    $data = $request->validate([
        'id_cliente'     => 'required|exists:clientes,id_cliente',
        'id_lote'        => 'required|exists:terrenos,id_terreno',
        'tipo_pago'      => 'required|in:Contado,Credito',
        'plazo_anios'    => 'nullable|in:1,2,3',
        'fecha_contrato' => 'required|date',
    ]);

    return DB::transaction(function () use ($data) {

        $terreno = Terrenos::where('id_terreno', $data['id_lote'])->lockForUpdate()->first();

        $precioTerreno = (float) ($terreno->precio_base ?? 0);

        if ($data['tipo_pago'] === 'Credito') {
            $plazo = (int) ($data['plazo_anios'] ?? 0);
            if (!in_array($plazo, [1, 2, 3])) {
                $plazo = 1;
            }

            Contrato::create([
                'id_cliente'      => $data['id_cliente'],
                'id_lote'         => $data['id_lote'],
                'tipo_pago'       => 'Credito',
                'plazo'           => $plazo,
                'precio_final'    => $precioTerreno,
                'estado_contrato' => 'Activo',
                'fecha_contrato'  => $data['fecha_contrato'],
            ]);

            $terreno->estado = 'Reservado';
            $terreno->save();

            return redirect()->route('contratos.index')->with('success', 'Contrato crédito creado correctamente.');
        }

        Contrato::create([
            'id_cliente'      => $data['id_cliente'],
            'id_lote'         => $data['id_lote'],
            'tipo_pago'       => 'Contado',
            'plazo'           => 0,
            'precio_final'    => $precioTerreno,
            'estado_contrato' => 'Pagado',
            'fecha_contrato'  => $data['fecha_contrato'],
        ]);

        $terreno->estado = 'Vendido';
        $terreno->save();

        return redirect()->route('contratos.index')->with('success', 'Contrato contado creado correctamente.');
    });
}

    public function edit(Contrato $contrato)
    {
        $contrato->load(['cliente', 'terreno.proyecto']);
        return view('contratos.edit', compact('contrato'));
    }

    public function update(Request $request, Contrato $contrato)
    {
        $data = $request->validate([
            'estado_contrato' => 'required|string|max:30',
        ]);

        $contrato->update($data);

        return redirect()->route('contratos.index')
            ->with('success', 'Contrato actualizado correctamente.');
    }

    public function destroy(Contrato $contrato)
    {
        return DB::transaction(function () use ($contrato) {

            $terreno = Terrenos::where('id_terreno', $contrato->id_lote)->first();

            if ($terreno && $terreno->estado !== 'Vendido') {
                $terreno->estado = 'Disponible';
                $terreno->save();
            }

            $contrato->delete();

            return redirect()->route('contratos.index')
                ->with('success', 'Contrato eliminado correctamente.');
        });
    }
    public function terrenosReservados()
{
    $idsReservados = Reserva::where('estado', 'Reservado')
        ->pluck('id_lote');

    $terrenos = Terrenos::with('proyecto')
        ->whereIn('id_terreno', $idsReservados)
        ->orderBy('numero_terreno')
        ->get();

    return response()->json($terrenos);
}


}
