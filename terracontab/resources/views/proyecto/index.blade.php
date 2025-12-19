@extends('layouts.app')


@section('content')
<div class="container-fluid mt-3">
     @include('partials.terreno_navbar', ['proyectos' => $proyectos])

    {{-- Encabezado --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h2 class="mb-0">Proyectos Inmobiliarios</h2>
            <p class="text-muted mb-0">
                Administra todos los proyectos y accede a sus terrenos.
            </p>
        </div>

        <a href="{{ route('proyectos.create') }}" class="btn btn-success">
            Crear proyecto
        </a>
    </div>

    {{-- Card principal --}}
    <div class="card dash-card">
        <div class="card-body">

            {{-- Barra de búsqueda --}}
            <form method="GET" action="{{ route('proyectos.index') }}" class="row g-2 mb-3">
                <div class="col-md-6">
                    <input type="text"
                           name="busqueda"
                           class="form-control"
                           placeholder="Buscar por nombre o código..."
                           value="{{ request('busqueda') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-success w-100">Buscar</button>
                </div>
            </form>

            {{-- Tabla / mensaje vacío --}}
            @if($proyectos->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Código</th>
                                <th>Ubicación</th>
                                <th>Fecha creación</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proyectos as $proyecto)
                                <tr>
                                    <td>{{ $proyecto->id_proyecto ?? $proyecto->id }}</td>
                                    <td>{{ $proyecto->nombre }}</td>
                                    <td>{{ $proyecto->codigo }}</td>
                                    <td>{{ $proyecto->ubicacion ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($proyecto->fecha_creacion)->format('d/m/Y') }}</td>

                                    <td class="text-end">
                                        <a href="{{ route('terrenos.index', $proyecto) }}" 
                                           class="btn btn-sm btn-outline-success">
                                            Ver terrenos
                                        </a>

                                        <a href="{{ route('proyectos.edit', $proyecto) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            Editar
                                        </a>

                                        <form action="{{ route('proyectos.destroy', $proyecto) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este proyecto?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $proyectos->links() }}
            @else
                <p class="mb-0">No hay proyectos registrados.</p>
            @endif

        </div>
    </div>
</div>

{{-- Modal crear proyecto --}}
@endsection
