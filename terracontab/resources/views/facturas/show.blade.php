@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Factura {{ $factura->numero }}</h2>
        <div>
            <a href="{{ route('facturas.index') }}" class="btn btn-outline-secondary">Volver</a>
            <a href="{{ route('facturas.descargar', $factura) }}" class="btn btn-success ms-2">Descargar PDF</a>
        </div>
    </div>

    <div class="card dash-card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="border rounded p-3">
                        <div class="text-muted">Cliente</div>
                        <div class="fs-6">{{ $factura->cliente }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="border rounded p-3">
                        <div class="text-muted">Cédula</div>
                        <div class="fs-6">{{ $factura->cedula ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3">
                        <div class="text-muted">Terreno</div>
                        <div class="fs-6">{{ $factura->terreno ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3">
                        <div class="text-muted">Fecha</div>
                        <div class="fs-6">{{ $factura->fecha_emision }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3">
                        <div class="text-muted">Estado</div>
                        <div class="fs-6">{{ $factura->estado }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3">
                        <div class="text-muted">Subtotal</div>
                        <div class="fs-5">${{ number_format($factura->subtotal, 2) }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3">
                        <div class="text-muted">IVA</div>
                        <div class="fs-5">${{ number_format($factura->iva, 2) }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3">
                        <div class="text-muted">Total</div>
                        <div class="fs-5">${{ number_format($factura->total, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
