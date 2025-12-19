@php
    $enContratos = request()->routeIs('contratos.*');
    $enPagos = request()->routeIs('contratos.pagos.*');
@endphp

<div class="mb-3">
    <div class="btn-group" role="group">
        <a href="{{ route('contratos.index') }}"
           class="btn btn-sm {{ $enContratos ? 'btn-success' : 'btn-outline-success' }}">
            Contratos
        </a>

        @if(isset($contrato) && $contrato && isset($contrato->id_contrato))
            <a href="{{ route('contratos.pagos.index', ['contrato' => $contrato->id_contrato]) }}"
               class="btn btn-sm {{ $enPagos ? 'btn-success' : 'btn-outline-success' }}">
                Pagos
            </a>
        @else
            <button type="button" class="btn btn-sm btn-outline-success" disabled>
                Pagos
            </button>
        @endif
    </div>

    @if(!isset($contrato) || !$contrato || !isset($contrato->id_contrato))
        <small class="text-muted d-block mt-1">
            Para ver pagos, primero selecciona un contrato.
        </small>
    @endif
</div>
