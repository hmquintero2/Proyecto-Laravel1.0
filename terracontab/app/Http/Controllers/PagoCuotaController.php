<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagoCuotaController extends Controller
{
    public function create(Request $request, Contrato $contrato)
    {
        $contrato->load(['cliente', 'terreno']);

        $cliente = $contrato->cliente;

        $reserva = (float) (DB::table('reservas')
            ->where('id_cliente', $cliente->id_cliente)
            ->orderByDesc('id_reserva')
            ->value('monto_reserva') ?? 0);

        $entrada = (float) str_replace(['.', ','], ['', '.'], (string) ($request->get('entrada') ?? 0));

        $precioTerreno = (float) (optional($contrato->terreno)->precio_base ?? 0);

        $plazo = (int) ($request->get('plazo') ?? 1);
        if (!in_array($plazo, [1, 2, 3])) $plazo = 1;

        $tipoPago = strtolower((string) ($contrato->tipo_pago ?? ''));
        $esCredito = $tipoPago === 'credito';

        $tasa = 0;
        if ($esCredito) {
            if ($plazo === 1) $tasa = 0.0333;
            if ($plazo === 2) $tasa = 0.0666;
            if ($plazo === 3) $tasa = 0.10;
        }

        $totalPago = $precioTerreno * (1 + $tasa);

        $totalPagado = (float) Pago::where('id_contrato', $contrato->id_contrato)->sum('monto');

        $saldo = $totalPago - ($reserva + $entrada + $totalPagado);
        if ($saldo < 0) $saldo = 0;

        return view('pagocuotas.create', compact(
            'contrato',
            'cliente',
            'plazo',
            'entrada',
            'reserva',
            'precioTerreno',
            'totalPago',
            'saldo'
        ));
    }

    public function store(Request $request, Contrato $contrato)
{
    $data = $request->validate([
        'fecha_pago' => 'required|date',
        'monto' => 'required|numeric|min:0.01',
        'entrada' => 'required|string',
        'plazo' => 'required|in:1,2,3',
    ]);

    $pago = Pago::create([
        'id_contrato' => $contrato->id_contrato,
        'monto' => $data['monto'],
        'fecha_pago' => $data['fecha_pago'],
        'tipo' => 'cuota',
    ]);

    return redirect()->route('pagocuotas.create', [
        'contrato' => $contrato->id_contrato,
        'entrada' => $data['entrada'],
        'plazo' => $data['plazo'],
    ])->with('success', 'Cuota registrada correctamente.')
      ->with('pago_id', $pago->id_pago);
}

}
