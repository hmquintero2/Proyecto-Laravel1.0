@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Editar proyecto</h3>
    <form method="POST" action="{{ route('proyectos.update', $proyecto) }}" class="row g-3">
    @csrf
    @method('PUT')

    <div class="col-12 col-md-6">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control"
               value="{{ $proyecto->nombre }}" required>
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Código</label>
        <input type="text" name="codigo" class="form-control"
               value="{{ $proyecto->codigo }}" required>
    </div>

    <div class="col-12">
        <label class="form-label">Ubicación</label>
        <input type="text" name="ubicacion" class="form-control"
               value="{{ $proyecto->ubicacion }}">
    </div>

    {{-- FECHA CREACIÓN (SOLO LECTURA) --}}
    <div class="col-12 col-md-6">
        <label class="form-label">Fecha de creación</label>
        <input type="text" class="form-control"
               value="{{ \Carbon\Carbon::parse($proyecto->fecha_creacion)->format('d/m/Y') }}"
               disabled>
    </div>

    <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

</div>
@endsection
