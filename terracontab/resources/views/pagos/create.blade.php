@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    @include('partials.contratos_navbar', ['contrato' => $contrato])

    <div class="card dash-card">
        <div class="card-body">
            <h3 class="mb-3">Pagar cuota</h3>

            <form method="POST" action="{{ route('contratos.pagos.store', ['contrato' => $contrato->id_contrato]) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Entrada</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="text" name="entrada" class="form-control"
                               value="{{ old('entrada', $contrato->entrada ?? '') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha de pago</label>
                    <input type="date" name="fecha_pago" class="form-control"
                           value="{{ old('fecha_pago') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Monto</label>
                    <input type="number" step="0.01" name="monto" class="form-control"
                           value="{{ old('monto') }}" required>
                </div>

                <button class="btn btn-success">Guardar</button>
                <a class="btn btn-outline-secondary"
                   href="{{ route('contratos.pagos.index', ['contrato' => $contrato->id_contrato]) }}">
                    Volver
                </a>
            </form>
        </div>
    </div>

</div>
@endsection
