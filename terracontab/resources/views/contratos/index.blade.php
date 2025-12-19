@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">
@include('partials.contratos_navbar', ['contrato' => null])


    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h2 class="mb-0">Contratos</h2>
            <p class="text-muted mb-0">Listado de contratos y acceso a pagos.</p>
        </div>

        <a href="{{ route('contratos.create') }}" class="btn btn-success">Crear contrato</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card dash-card">
        <div class="card-body">

            <form method="GET" action="{{ route('contratos.index') }}" class="row g-2 mb-3">
                <div class="col-12 col-md-6">
                    <input type="text" name="busqueda" class="form-control"
                           placeholder="Buscar por cliente o número de terreno..."
                           value="{{ request('busqueda') }}">
                </div>
                <div class="col-12 col-md-2">
                    <button class="btn btn-outline-success w-100">Buscar</button>
                </div>
                <div class="col-12 col-md-2">
                    <a href="{{ route('contratos.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Proyecto</th>
                            <th>Terreno</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contratos as $c)
                            <tr>
                                <td>{{ $c->id_contrato }}</td>
                                <td>{{ $c->cliente->nombres }} {{ $c->cliente->apellidos }}</td>
                                <td>{{ optional(optional($c->terreno)->proyecto)->nombre ?? '-' }}</td>
                                <td>{{ optional($c->terreno)->numero_terreno ?? '-' }}</td>
                                <td>{{ $c->tipo_pago }}</td>
                                <td>{{ $c->estado_contrato }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-success" href="{{ route('contratos.pagos.index', ['contrato' => $c->id_contrato]) }}">Pagos</a>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('contratos.edit', $c) }}">Editar</a>
                                    <form method="POST" action="{{ route('contratos.destroy', $c) }}" class="d-inline" onsubmit="return confirm('¿Eliminar contrato?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7">No hay contratos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $contratos->links() }}

        </div>
    </div>
</div>
@endsection
