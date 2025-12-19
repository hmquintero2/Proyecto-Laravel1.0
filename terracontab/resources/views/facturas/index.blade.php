@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Facturas</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card dash-card">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($facturas as $f)
                        <tr>
                            <td>{{ $f->numero }}</td>
                            <td>{{ $f->fecha_emision }}</td>
                            <td>{{ $f->cliente }}</td>
                            <td>${{ number_format($f->total, 2) }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('facturas.show', $f) }}">Ver</a>
                                <form method="POST" action="{{ route('facturas.destroy', $f) }}" class="d-inline" onsubmit="return confirm('¿Eliminar factura?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No hay facturas.</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $facturas->links() }}
        </div>
    </div>

</div>
@endsection
