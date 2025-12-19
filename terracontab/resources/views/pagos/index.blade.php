@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    @include('partials.contratos_navbar', ['contrato' => $contrato])

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h2 class="mb-0">Pagos</h2>
            <p class="text-muted mb-0">Cliente: {{ $cliente->nombres }} {{ $cliente->apellidos }} | Terreno: {{ optional($contrato->terreno)->numero_terreno ?? '-' }}</p>
        </div>

        <a href="{{ route('pagocuotas.create', ['contrato' => $contrato->id_contrato, 'plazo' => $plazoSeleccionado, 'entrada' => $entrada]) }}" class="btn btn-success">
            Pagar cuota
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card dash-card mb-3">
        <div class="card-body">

            <form class="row g-2 align-items-end" method="GET" action="{{ route('contratos.pagos.index', ['contrato' => $contrato->id_contrato]) }}">
    <div class="col-12 col-md-3">
        <label class="form-label mb-1">Entrada</label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="text" name="entrada" class="form-control"
                   value="{{ request('entrada', $entrada ?? 0) }}">
        </div>
    </div>

    <div class="col-12 col-md-3">
        <label class="form-label mb-1">Plazo</label>
        <select name="plazo" class="form-select">
            <option value="1" {{ $plazoSeleccionado == 1 ? 'selected' : '' }}>1 año</option>
            <option value="2" {{ $plazoSeleccionado == 2 ? 'selected' : '' }}>2 años</option>
            <option value="3" {{ $plazoSeleccionado == 3 ? 'selected' : '' }}>3 años</option>
        </select>
    </div>

    <div class="col-12 col-md-2">
        <button class="btn btn-outline-success w-100">Calcular</button>
    </div>
</form>


            <hr>

            <div class="row g-3">
    <div class="col-12 col-md-3">
        <div class="border rounded p-3">
            <div class="text-muted">Entrada</div>
            <div class="fs-5">${{ number_format($entrada, 2) }}</div>
        </div>
    </div>

    <div class="col-12 col-md-3">
        <div class="border rounded p-3">
            <div class="text-muted">Monto de reservación</div>
            <div class="fs-5">${{ number_format($reserva, 2) }}</div>
        </div>
    </div>

    <div class="col-12 col-md-3">
        <div class="border rounded p-3">
            <div class="text-muted">Precio base del terreno</div>
            <div class="fs-5">${{ number_format($precioTerreno, 2) }}</div>
        </div>
    </div>

    <div class="col-12 col-md-3">
        <div class="border rounded p-3">
            <div class="text-muted">Total a pagar ({{ $plazoSeleccionado }} año{{ $plazoSeleccionado > 1 ? 's' : '' }})</div>
            <div class="fs-5">${{ number_format($totalConInteres, 2) }}</div>
        </div>
    </div>

    <div class="col-12 col-md-3">
        <div class="border rounded p-3">
            <div class="text-muted">Valor de la cuota</div>
            <div class="fs-5">${{ number_format($valorCuota, 2) }}</div>
        </div>
    </div>

    <div class="col-12 col-md-3">
        <div class="border rounded p-3">
            <div class="text-muted">Saldo pendiente</div>
            <div class="fs-5">${{ number_format($saldo, 2) }}</div>
        </div>
    </div>
</div>

    <div class="card dash-card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha de pago</th>
                            <th>Monto</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pagos as $pago)
                            <tr>
                                <td>{{ $pago->id_pago ?? $pago->id }}</td>
                                <td>{{ $pago->fecha_pago }}</td>
                                <td>${{ number_format($pago->monto, 2) }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="{{ route('pagos.edit', ['pago' => ($pago->id_pago ?? $pago->id)]) }}">
                                        Editar
                                    </a>

                                    <form action="{{ route('pagos.destroy', ['pago' => ($pago->id_pago ?? $pago->id)]) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar este pago?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No hay pagos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $pagos->appends(['plazo' => $plazoSeleccionado])->links() }}

        </div>
    </div>

</div>
@endsection
