@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0">Crear contrato</h2>
            <p class="text-muted mb-0">Reserva + entrada se descuentan automáticamente.</p>
        </div>
        <a href="{{ route('contratos.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card dash-card">
        <div class="card-body">
            <form method="POST" action="{{ route('contratos.store') }}" class="row g-3">
                @csrf

                <div class="col-12 col-md-6">
                    <label class="form-label">Cliente</label>
                    <select name="id_cliente" class="form-select" required>
                        <option value="">Seleccione</option>
                        @foreach($clientes as $cl)
                            <option value="{{ $cl->id_cliente }}">{{ $cl->nombres }} {{ $cl->apellidos }} - {{ $cl->cedula_ruc }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Terreno</label>
                   <select id="terreno" name="id_lote" class="form-select" required>
                        <option value="">Seleccione</option>
                        @foreach($terrenos as $t)
                            <option value="{{ $t->id_terreno }}">{{ optional($t->proyecto)->nombre ?? '-' }} - {{ $t->numero_terreno }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label">Tipo de pago</label>
                    <select name="tipo_pago" class="form-select" required>
                        <option value="Contado">Contado</option>
                        <option value="Credito">Crédito</option>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label">Fecha contrato</label>
                    <input type="date" name="fecha_contrato" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>

                <div class="col-12 d-flex flex-column flex-sm-row gap-2">
                    <button class="btn btn-success">Guardar</button>
                    <a href="{{ route('contratos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const terrenoSelect = document.getElementById('terreno');

    fetch('/terrenos-reservados', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => res.json())
        .then(data => {
            terrenoSelect.innerHTML = '<option value="">Seleccione</option>';

            if (!data || data.length === 0) {
                terrenoSelect.innerHTML = '<option value="">No hay terrenos reservados</option>';
                return;
            }

            data.forEach(t => {
                terrenoSelect.innerHTML += `<option value="${t.id_terreno}">${t.proyecto?.nombre ?? ''} - ${t.numero_terreno}</option>`;
            });
        });
});
</script>


</div>
@endsection
