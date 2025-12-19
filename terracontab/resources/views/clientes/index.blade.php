@extends('layouts.app')

@section('content')
  @include('partials.clientes_reservas_navbar')
<div class="container-fluid mt-3">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h2 class="mb-0">Clientes</h2>
            <p class="text-muted mb-0">Administra tus clientes registrados.</p>
        </div>

        <a href="{{ route('clientes.create') }}" class="btn btn-success">
            Crear cliente
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card dash-card">
        <div class="card-body">

            <form method="GET" action="{{ route('clientes.index') }}" class="row g-2 mb-3">
                <div class="col-12 col-md-6">
                    <input type="text" name="busqueda" class="form-control"
                           placeholder="Buscar por nombres, apellidos o cédula..."
                           value="{{ request('busqueda') }}">
                </div>
                <div class="col-12 col-md-2">
                    <button class="btn btn-outline-success w-100" type="submit">Buscar</button>
                </div>
                <div class="col-12 col-md-2">
                    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a>
                </div>
            </form>

            @if($clientes->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombres</th>
                                <th>Apellidos</th>
                                <th>Cédula/RUC</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clientes as $c)
                                <tr>
                                    <td>{{ $c->id_cliente }}</td>
                                    <td>{{ $c->nombres }}</td>
                                    <td>{{ $c->apellidos }}</td>
                                    <td>{{ $c->cedula_ruc }}</td>
                                    <td>{{ $c->correo ?? '-' }}</td>
                                    <td>{{ $c->telefono ?? '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('clientes.edit', $c) }}" class="btn btn-sm btn-outline-primary">
                                            Editar
                                        </a>

                                        <form action="{{ route('clientes.destroy', $c) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este cliente?');">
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

                {{ $clientes->links() }}
            @else
                <p class="mb-0">No hay clientes registrados.</p>
            @endif

        </div>
    </div>
</div>
@endsection
