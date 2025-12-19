{{-- resources/views/partials/terrenos_navbar.blade.php --}}
@php
    // Si ya tenemos proyecto en la vista, usamos ese.
    // Si estamos en proyectos.index, usamos el primer proyecto de la lista (si existe).
    $proyectoDesdeLista = isset($proyectos) && $proyectos->count() ? $proyectos->first() : null;
    $proyectoDestino = $proyecto ?? $proyectoDesdeLista;
@endphp

<div class="mb-3">
    <div class="btn-group" role="group">

        {{-- Pestaña Proyectos --}}
        <a href="{{ route('proyectos.index') }}"
           class="btn {{ request()->routeIs('proyectos.*') ? 'btn-success' : 'btn-outline-success' }}">
            Proyectos
        </a>

        {{-- Pestaña Terrenos --}}
        @if ($proyectoDestino)
            <a href="{{ route('terrenos.index', $proyectoDestino) }}"
               class="btn {{ request()->routeIs('terrenos.*') ? 'btn-success' : 'btn-outline-success' }}">
                Terrenos
            </a>
        @else
            <button class="btn btn-outline-secondary" disabled>
                Terrenos
            </button>
        @endif
    </div>
</div>
