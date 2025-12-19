<div class="mb-3">
    <div class="btn-group" role="group">
        <a href="{{ route('clientes.index') }}"
           class="btn {{ request()->routeIs('clientes.*') ? 'btn-success' : 'btn-outline-success' }}">
            Clientes
        </a>

        <a href="{{ route('reservas.index') }}"
           class="btn {{ request()->routeIs('reservas.*') ? 'btn-success' : 'btn-outline-success' }}">
            Reservas
        </a>
    </div>
</div>
