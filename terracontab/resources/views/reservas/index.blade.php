@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">

    @include('partials.clientes_reservas_navbar')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2>Reservas</h2>
            <p class="text-muted mb-0">
                Gestiona las reservas de terrenos realizadas por los clientes.
            </p>
        </div>

        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearReservaModal">
            Crear reserva
        </button>
    </div>

    <div class="card dash-card">
        <div class="card-body">

            {{-- Filtros --}}
            <form method="GET" action="{{ route('reservas.index') }}" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="busqueda" class="form-control"
                           placeholder="Buscar por cliente o número de terreno..."
                           value="{{ request('busqueda') }}">
                </div>
                <div class="col-md-3">
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="Reservado" {{ request('estado')=='Reservado' ? 'selected' : '' }}>Reservado</option>
                        <option value="Disponible" {{ request('estado')=='Disponible' ? 'selected' : '' }}>Disponible</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-success w-100">Filtrar</button>
                </div>
            </form>

            @if($reservas->count())
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha reserva</th>
                            <th>Monto</th>
                            <th>Fecha caducidad</th>
                            <th>Estado</th>
                            <th>Terreno</th>
                            <th>Proyecto</th>
                            <th>Cliente</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservas as $reserva)
                            <tr>
                                <td>{{ $reserva->id_reserva }}</td>
                                <td>{{ \Carbon\Carbon::parse($reserva->fecha_reserva)->format('d/m/Y') }}</td>
                                <td>${{ number_format($reserva->monto_reserva, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($reserva->fecha_caducidad)->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $reserva->estado == 'Reservado' ? 'bg-warning text-dark' : 'bg-success' }}">
                                        {{ $reserva->estado }}
                                    </span>
                                </td>
                                <td>{{ $reserva->lote->numero_terreno ?? '-' }}</td>
                                <td>{{ $reserva->lote->proyecto->nombre ?? '-' }}</td>
                                <td>{{ $reserva->cliente->nombre_completo ?? '-' }}</td>
                                <td class="text-end">
                                    <form action="{{ route('reservas.destroy', $reserva) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Eliminar esta reserva?');">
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

                {{ $reservas->links() }}
            @else
                <p class="mb-0">No hay reservas registradas.</p>
            @endif
        </div>
    </div>
</div>

{{-- Modal crear reserva --}}
<div class="modal fade" id="crearReservaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('reservas.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Crear reserva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3">
                    <label class="form-label">Cliente</label>
                    <select name="id_cliente" class="form-select" required>
                        <option value="">Seleccione un cliente...</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id_cliente }}">
                                {{ $cliente->nombre_completo }} ({{ $cliente->cedula_ruc }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Terreno (solo disponibles)</label>
                    <select name="id_lote" class="form-select" required>
                        <option value="">Seleccione un terreno...</option>
                        @foreach($terrenosDisponibles as $terreno)
                            <option value="{{ $terreno->id_terreno }}">
                                Proyecto: {{ $terreno->proyecto->nombre ?? '-' }} 
                                — Terreno: {{ $terreno->numero_terreno }} 
                                — Estado: {{ $terreno->estado }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Monto de la reserva</label>
                    <input type="number" step="0.01" name="monto_reserva" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha de reserva</label>
                    <input type="date" name="fecha_reserva" class="form-control"
                           value="{{ now()->format('Y-m-d') }}">
                    <small class="text-muted">La fecha de caducidad será 15 días después.</small>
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
