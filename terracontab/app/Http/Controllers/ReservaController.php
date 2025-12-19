<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\Terrenos;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->get('estado');
        $busqueda = $request->get('busqueda');

        $query = Reserva::with(['cliente', 'lote.proyecto']);

        if ($estado) {
            $query->where('estado', $estado);
        }

        if ($busqueda) {
            $query->whereHas('cliente', function ($q) use ($busqueda) {
                $q->where('nombres', 'LIKE', "%{$busqueda}%")
                  ->orWhere('apellidos', 'LIKE', "%{$busqueda}%")
                  ->orWhere('cedula_ruc', 'LIKE', "%{$busqueda}%");
            })->orWhereHas('lote', function ($q) use ($busqueda) {
                $q->where('numero_terreno', 'LIKE', "%{$busqueda}%");
            });
        }

        $reservas = $query->orderBy('fecha_reserva', 'desc')->paginate(10);

        // Para el modal de crear reserva
        $clientes = Cliente::orderBy('nombres')->get();
        $terrenosDisponibles = Terrenos::where('estado', 'Disponible')->with('proyecto')->get();

        return view('reservas.index', compact('reservas', 'clientes', 'terrenosDisponibles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_cliente'      => 'required|exists:clientes,id_cliente',
            'id_lote'         => 'required|exists:terrenos,id_terreno',
            'monto_reserva'   => 'required|numeric|min:0',
            'fecha_reserva'   => 'nullable|date',
        ]);

        // Fecha de reserva (hoy si no se envía)
        $fechaReserva = $data['fecha_reserva'] ?? Carbon::now()->toDateString();

        $data['fecha_reserva']   = $fechaReserva;
        $data['fecha_caducidad'] = Carbon::parse($fechaReserva)->addDays(15)->toDateString();
        $data['estado']          = 'Reservado';

        Reserva::create($data);

        // Actualizar estado del terreno (Reservado)
        Terrenos::where('id_terreno', $data['id_lote'])
            ->update(['estado' => 'Reservado']);

        return redirect()->route('reservas.index')
                         ->with('success', 'Reserva creada correctamente.');
    }

    public function destroy(Reserva $reserva)
    {
        // Al eliminar la reserva podrías volver el lote a Disponible si quieres
        if ($reserva->lote) {
            $reserva->lote->update(['estado' => 'Disponible']);
        }

        $reserva->delete();

        return redirect()->route('reservas.index')
                         ->with('success', 'Reserva eliminada correctamente.');
    }
}
