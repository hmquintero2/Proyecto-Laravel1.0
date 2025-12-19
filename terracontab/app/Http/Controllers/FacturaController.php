<?php

namespace App\Http\Controllers;
 use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Contrato;
use App\Models\Factura;
use App\Models\Pago;
use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        $facturas = Factura::orderByDesc('id_factura')->paginate(10);
        return view('facturas.index', compact('facturas'));
    }

    public function show(Factura $factura)
    {
        return view('facturas.show', compact('factura'));
    }

    public function generar(Request $request, Contrato $contrato)
    {
        $data = $request->validate([
            'pago_id' => 'required'
        ]);

        $pago = Pago::where('id_contrato', $contrato->id_contrato)
            ->where('id_pago', $data['pago_id'])
            ->firstOrFail();

        $contrato->load(['cliente', 'terreno']);

        $numero = 'FAC-' . str_pad((string) (Factura::max('id_factura') + 1), 6, '0', STR_PAD_LEFT);

        $cliente = trim(($contrato->cliente->nombres ?? '') . ' ' . ($contrato->cliente->apellidos ?? ''));
        $cedula = $contrato->cliente->cedula_ruc ?? null;
        $terreno = $contrato->terreno->numero_terreno ?? null;

        $subtotal = (float) $pago->monto;
        $iva = 0;
        $total = $subtotal + $iva;

        Factura::create([
            'id_contrato' => $contrato->id_contrato,
            'id_pago' => $pago->id_pago,
            'numero' => $numero,
            'fecha_emision' => $pago->fecha_pago,
            'cliente' => $cliente,
            'cedula' => $cedula,
            'terreno' => $terreno,
            'subtotal' => $subtotal,
            'iva' => $iva,
            'total' => $total,
            'estado' => 'Emitida'
        ]);

        return redirect()->route('facturas.index')->with('success', 'Factura generada correctamente.');
    }

    public function destroy(Factura $factura)
    {
        $factura->delete();
        return redirect()->route('facturas.index')->with('success', 'Factura eliminada.');
    }


public function descargar(Factura $factura)
{
    $pdf = Pdf::loadView('facturas.pdf', compact('factura'))
        ->setPaper('a4', 'portrait');

    return $pdf->download('Factura_'.$factura->numero.'.pdf');
}

}
