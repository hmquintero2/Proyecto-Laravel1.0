@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">
@include('partials.contratos_navbar')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0">Editar contrato</h2>
            <p class="text-muted mb-0">{{ $contrato->cliente->nombres }} {{ $contrato->cliente->apellidos }}</p>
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
            <form method="POST" action="{{ route('contratos.update', $contrato) }}" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-12 col-md-6">
                    <label class="form-label">Estado del contrato</label>
                    <input type="text" name="estado_contrato" class="form-control" value="{{ $contrato->estado_contrato }}" required>
                </div>

                <div class="col-12 d-flex flex-column flex-sm-row gap-2">
                    <button class="btn btn-success">Actualizar</button>
                    <a href="{{ route('contratos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
