
@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card dash-card">
        <div class="card-body">
            <h3 class="mb-3">Pagar cuota</h3>

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <div class="border rounded p-3">
                        <div class="text-muted">Cliente</div>
                        <div class="fs-6">{{ $cliente->nombres }} {{ $cliente->apellidos }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="border rounded p-3">
                        <div class="text-muted">Terreno</div>
                        <div class="fs-6">{{ optional($contrato->terreno)->numero_terreno ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3">
                        <div class="text-muted">Monto total del pago ({{ $plazo }} año{{ $plazo > 1 ? 's' : '' }})</div>
                        <div class="fs-5">${{ number_format($totalPago, 2) }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3">
                        <div class="text-muted">Saldo pendiente</div>
                        <div class="fs-5">${{ number_format($saldo, 2) }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3">
                        <div class="text-muted">Reserva</div>
                        <div class="fs-5">${{ number_format($reserva, 2) }}</div>
                    </div>
                </div>
            </div>

            <form method="GET" action="{{ route('pagocuotas.create', ['contrato' => $contrato->id_contrato]) }}" class="row g-2 align-items-end mb-3">
                <div class="col-12 col-md-3">
                    <label class="form-label mb-1">Entrada</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="text" name="entrada" class="form-control" value="{{ request('entrada', $entrada) }}">
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label mb-1">Plazo</label>
                    <select name="plazo" class="form-select">
                        <option value="1" {{ $plazo == 1 ? 'selected' : '' }}>1 año</option>
                        <option value="2" {{ $plazo == 2 ? 'selected' : '' }}>2 años</option>
                        <option value="3" {{ $plazo == 3 ? 'selected' : '' }}>3 años</option>
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <button class="btn btn-outline-success w-100">Calcular</button>
                </div>

                <div class="col-12 col-md-4 text-md-end">
                    <a href="{{ route('contratos.pagos.index', ['contrato' => $contrato->id_contrato, 'entrada' => $entrada, 'plazo' => $plazo]) }}" class="btn btn-outline-secondary">
                        Volver a pagos
                    </a>
                </div>
            </form>

            <form method="POST" action="{{ route('pagocuotas.store', ['contrato' => $contrato->id_contrato]) }}" class="row g-2 align-items-end">
                @csrf

                <input type="hidden" name="entrada" value="{{ $entrada }}">
                <input type="hidden" name="plazo" value="{{ $plazo }}">

                <div class="col-12 col-md-4">
                    <label class="form-label mb-1">Fecha de pago</label>
                    <input type="date" name="fecha_pago" class="form-control" required>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label mb-1">Monto</label>
                    <input type="number" step="0.01" name="monto" class="form-control" required>
                </div>

                <div class="col-12 col-md-4 d-grid">
                    <button class="btn btn-success">Registrar cuota</button>
                </div>
            </form>

@if(session('pago_id'))
<form method="POST" action="{{ route('facturas.generar', ['contrato' => $contrato->id_contrato]) }}" class="mt-3 text-end">
    @csrf
    <input type="hidden" name="pago_id" value="{{ session('pago_id') }}">
    <button class="btn btn-primary">Generar factura</button>
</form>
@endif

        </div>
    </div>

</div>
@endsection
