<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagoController extends Controller
{
public function index(Request $request, Contrato $contrato)
{
    $contrato->load(['cliente', 'terreno']);

    $cliente = $contrato->cliente;

    $reserva = (float) (DB::table('reservas')
        ->where('id_cliente', $cliente->id_cliente)
        ->orderByDesc('id_reserva')
        ->value('monto_reserva') ?? 0);

    $entrada = (float) str_replace(['.', ','], ['', '.'], (string) ($request->get('entrada') ?? 0));

    $precioTerreno = (float) (
        optional($contrato->terreno)->precio_base
        ?? 0
    );

    $plazoSeleccionado = (int) ($request->get('plazo') ?? 1);
    if (!in_array($plazoSeleccionado, [1, 2, 3])) $plazoSeleccionado = 1;

    $tipoPago = strtolower((string) ($contrato->tipo_pago ?? ''));
    $esCredito = $tipoPago === 'credito';

    $tasa = 0;
    if ($esCredito) {
        if ($plazoSeleccionado === 1) $tasa = 0.0333;
        if ($plazoSeleccionado === 2) $tasa = 0.0666;
        if ($plazoSeleccionado === 3) $tasa = 0.10;
    }

    $totalConInteres = $precioTerreno * (1 + $tasa);

    $totalPagado = (float) Pago::where('id_contrato', $contrato->id_contrato)->sum('monto');

    $saldo = $totalConInteres - ($reserva + $entrada + $totalPagado);
    if ($saldo < 0) $saldo = 0;

    $cuotas = $plazoSeleccionado * 12;
    $valorCuota = $cuotas > 0 ? ($saldo / $cuotas) : 0;

    $pagos = Pago::where('id_contrato', $contrato->id_contrato)
        ->orderByDesc('fecha_pago')
        ->paginate(10);

    return view('pagos.index', compact(
        'contrato',
        'cliente',
        'reserva',
        'entrada',
        'precioTerreno',
        'plazoSeleccionado',
        'totalConInteres',
        'valorCuota',
        'saldo',
        'pagos'
    ));
}

    public function create(Request $request, Contrato $contrato)
    {
        $contrato->load(['cliente', 'terreno']);

        $plazo = (int) ($request->get('plazo') ?? ($contrato->plazo ?? 1));
        if (!in_array($plazo, [1,2,3])) $plazo = 1;

        $entrada = (float) str_replace(['.', ','], ['', '.'], (string) ($request->get('entrada') ?? $contrato->entrada ?? 0));

        return view('pagos.create', compact('contrato', 'plazo', 'entrada'));
    }


    public function store(Request $request, Contrato $contrato)
{
    $data = $request->validate([
        'entrada'     => 'required|string',
        'monto'       => 'required|numeric|min:0.01',
        'fecha_pago'  => 'required|date',
    ]);

    $entrada = (float) str_replace(['.', ','], ['', '.'], $data['entrada']);

    $contrato->update([
        'entrada' => $entrada,
    ]);

    Pago::create([
        'id_contrato' => $contrato->id_contrato,
        'monto'       => $data['monto'],
        'fecha_pago'  => $data['fecha_pago'],
        'tipo'        => 'cuota',
    ]);

    return redirect()->route('contratos.pagos.index', ['contrato' => $contrato->id_contrato])
        ->with('success', 'Pago registrado correctamente.');
}
    public function edit(Pago $pago)
    {
        $contrato = Contrato::where('id_contrato', $pago->id_contrato)->first();
        $cliente = $contrato ? $contrato->cliente : null;

        return view('pagos.edit', compact('pago', 'contrato', 'cliente'));
    }

    public function update(Request $request, Pago $pago)
    {
        $data = $request->validate([
            'monto' => 'required|numeric|min:0.01',
            'fecha_pago' => 'required|date',
        ]);

        $pago->update([
            'monto' => $data['monto'],
            'fecha_pago' => $data['fecha_pago'],
        ]);

        return redirect()->route('contratos.pagos.index', ['contrato' => $pago->id_contrato])
            ->with('success', 'Pago actualizado correctamente.');
    }

    public function destroy(Pago $pago)
    {
        $idContrato = $pago->id_contrato;
        $pago->delete();

        return redirect()->route('contratos.pagos.index', ['contrato' => $idContrato])
            ->with('success', 'Pago eliminado correctamente.');
    }
    
}
