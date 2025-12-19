<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->get('busqueda');

        $query = Cliente::query();

        if ($busqueda) {
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombres', 'LIKE', "%{$busqueda}%")
                  ->orWhere('apellidos', 'LIKE', "%{$busqueda}%")
                  ->orWhere('cedula_ruc', 'LIKE', "%{$busqueda}%");
            });
        }

        $clientes = $query->orderBy('nombres')->paginate(10)->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombres'    => 'required|string|max:255',
            'apellidos'  => 'required|string|max:255',
            'cedula_ruc' => 'required|string|max:20|unique:clientes,cedula_ruc',
            'correo'     => 'nullable|email|max:255',
            'telefono'   => 'nullable|string|max:50',
            'direccion'  => 'nullable|string|max:255',
        ]);

        Cliente::create($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nombres'    => 'required|string|max:255',
            'apellidos'  => 'required|string|max:255',
            'cedula_ruc' => 'required|string|max:20|unique:clientes,cedula_ruc,' . $cliente->id_cliente . ',id_cliente',
            'correo'     => 'nullable|email|max:255',
            'telefono'   => 'nullable|string|max:50',
            'direccion'  => 'nullable|string|max:255',
        ]);

        $cliente->update($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        DB::transaction(function () use ($cliente) {
            // si tienes reservas(), aquí se borran primero
            if (method_exists($cliente, 'reservas')) {
                $cliente->reservas()->delete();
            }

            $cliente->delete();
        });

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}
