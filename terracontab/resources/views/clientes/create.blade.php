@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0">Crear cliente</h2>
            <p class="text-muted mb-0">Registra un nuevo cliente.</p>
        </div>

        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa estos campos:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card dash-card">
        <div class="card-body">
            <form method="POST" action="{{ route('clientes.store') }}" class="row g-3">
                @csrf

                <div class="col-12 col-md-6">
                    <label class="form-label">Nombres</label>
                    <input type="text" name="nombres" class="form-control" required value="{{ old('nombres') }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Apellidos</label>
                    <input type="text" name="apellidos" class="form-control" required value="{{ old('apellidos') }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Cédula/RUC</label>
                    <input type="text" name="cedula_ruc" class="form-control" required value="{{ old('cedula_ruc') }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Correo</label>
                    <input type="email" name="correo" class="form-control" value="{{ old('correo') }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion" class="form-control" value="{{ old('direccion') }}">
                </div>

                <div class="col-12 d-flex flex-column flex-sm-row gap-2">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
