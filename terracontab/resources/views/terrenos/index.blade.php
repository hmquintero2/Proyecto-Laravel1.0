{{-- resources/views/terrenos/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    {{-- Tabs Proyectos / Terrenos --}}
    @include('partials.terreno_navbar', ['proyecto' => $proyecto])

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2>Terrenos del proyecto: {{ $proyecto->nombre }}</h2>
            <p class="text-muted mb-0">
                Código: {{ $proyecto->codigo }} —
                Ubicación: {{ $proyecto->ubicacion ?? 'Sin ubicación' }}
            </p>
        </div>

        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearTerrenoModal">
            Añadir terreno
        </button>
    </div>

    {{-- Card principal --}}
    <div class="card dash-card">
        <div class="card-body">

            {{-- Filtros --}}
            <form method="GET" action="{{ route('terrenos.index', $proyecto) }}" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text"
                           name="numero_terreno"
                           class="form-control"
                           placeholder="Buscar por número de terreno..."
                           value="{{ request('numero_terreno') }}">
                </div>

                <div class="col-md-3">
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="Disponible" {{ request('estado')=='Disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="Reservado" {{ request('estado')=='Reservado' ? 'selected' : '' }}>Reservado</option>
                        <option value="Vendido" {{ request('estado')=='Vendido' ? 'selected' : '' }}>Vendido</option>
                        <option value="Bloqueado" {{ request('estado')=='Bloqueado' ? 'selected' : '' }}>Bloqueado</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-success w-100">Filtrar</button>
                </div>
            </form>

            {{-- Tabla de terrenos --}}
            @if($terrenos->count())
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Número de terreno</th>
                            <th>Área (m²)</th>
                            <th>Precio base</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($terrenos as $terreno)
                            <tr>
                                <td>{{ $terreno->id_terreno ?? $terreno->id }}</td>
                                <td>{{ $terreno->numero_terreno }}</td>
                                <td>{{ number_format($terreno->area_m2, 2) }}</td>
                                <td>{{ $terreno->precio_base ? '$'.number_format($terreno->precio_base, 2) : '-' }}</td>
                                <td>
                                    <span class="badge 
                                        @switch($terreno->estado)
                                            @case('Disponible') bg-success @break
                                            @case('Reservado') bg-warning text-dark @break
                                            @case('Vendido') bg-secondary @break
                        
                                            @default bg-light text-dark
                                        @endswitch">
                                        {{ $terreno->estado }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if($terreno->plano_path)
                                        <a href="{{ asset('storage/'.$terreno->plano_path) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-info">
                                            Ver plano
                                        </a>
                                        <div class="row g-2">
  <div class="col-12 col-md-4">
      <label class="form-label">Cantidad</label>
      <input type="number" name="cantidad" class="form-control" min="1" value="1">
      <small class="text-muted">
          Si pones 10, creará 10 terrenos.
      </small>
  </div>

  <div class="col-12 col-md-4 d-flex align-items-end">
      <div class="form-check">
          <input class="form-check-input" type="checkbox" name="incrementar" value="1" id="incCheck" checked>
          <label class="form-check-label" for="incCheck">
              Incrementar número (si termina en dígitos)
          </label>
      </div>
  </div>
</div>

                                    @endif
                                    <form action="{{ route('terrenos.destroy', ['terreno' => $terreno->id_terreno]) }}"
      method="POST"
      class="d-inline"
      onsubmit="return confirm('¿Eliminar este terreno?');">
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

                {{ $terrenos->links() }}
            @else
                <p class="mb-0">No hay terrenos registrados para este proyecto.</p>
            @endif

        </div>
    </div>
</div>

{{-- Modal crear terreno --}}
<div class="modal fade" id="crearTerrenoModal" tabindex="-1" aria-labelledby="crearTerrenoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('terrenos.store', $proyecto) }}" 
              enctype="multipart/form-data"
              class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="crearTerrenoLabel">Añadir terreno</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3">
                    <label class="form-label">Número de terreno</label>
                    <input type="text" name="numero_terreno" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Área (m²)</label>
                    <input type="number" step="0.01" name="area_m2" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio base</label>
                    <input type="number" step="0.01" name="precio_base" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="Disponible">Disponible</option>
                        <option value="Reservado">Reservado</option>
                        <option value="Vendido">Vendido</option>
                        <option value="Bloqueado">Bloqueado</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Plano (imagen opcional)</label>
                    <input type="file" name="plano" class="form-control" accept="image/*">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection
