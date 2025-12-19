@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    @include('partials.contratos_navbar', ['contrato' => $contrato])

    <div class="card dash-card">
        <div class="card-body">
            <h3 class="mb-3">Editar pago</h3>

            <form method="POST" action="{{ route('pagos.update', ['pago' => ($pago->id_pago ?? $pago->id)]) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Fecha de pago</label>
                    <input type="date" name="fecha_pago" class="form-control" value="{{ old('fecha_pago', $pago->fecha_pago) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Monto</label>
                    <input type="number" step="0.01" name="monto" class="form-control" value="{{ old('monto', $pago->monto) }}" required>
                </div>

                <button class="btn btn-success">Actualizar</button>
                <a class="btn btn-outline-secondary" href="{{ route('contratos.pagos.index', ['contrato' => $pago->id_contrato]) }}">Volver</a>
            </form>
        </div>
    </div>

</div>
@endsection
