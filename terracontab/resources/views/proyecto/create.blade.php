@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0">Crear proyecto</h2>
            <p class="text-muted mb-0">Completa la información del proyecto.</p>
        </div>

        {{-- ✅ Volver --}}
        <a href="{{ route('proyectos.index') }}" class="btn btn-outline-secondary" role="button">
            Volver
        </a>
    </div>

    {{-- ✅ Mostrar errores de validación (si Guardar “se queda”, aquí verás por qué) --}}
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

            <form method="POST" action="{{ route('proyectos.store') }}" class="row g-3">
                @csrf

                <div class="col-12 col-md-6">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" required value="{{ old('nombre') }}">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" class="form-control" required value="{{ old('codigo') }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Ubicación</label>
                    <input type="text" name="ubicacion" class="form-control" value="{{ old('ubicacion') }}">
                </div>

                <div class="col-12 d-flex flex-column flex-sm-row gap-2">
                    {{-- ✅ Submit explícito --}}
                    <button type="submit" class="btn btn-success">Guardar</button>

                    {{-- ✅ Cancelar --}}
                    <a href="{{ route('proyectos.index') }}" class="btn btn-secondary" role="button">
                        Cancelar
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
