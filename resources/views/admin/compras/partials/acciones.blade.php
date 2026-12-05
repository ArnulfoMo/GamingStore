@use('App\Models\Compra')
@php $esAdmin = auth()->user()->isAdmin(); @endphp

<div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.compras.show', $compra) }}" class="btn btn-outline-light btn-sm">Ver</a>

    @if ($compra->estado == Compra::PENDIENTE)
        @if ($esAdmin)
            <a href="{{ route('admin.compras.edit', $compra) }}" class="btn btn-outline-light btn-sm">Editar</a>
            <form action="{{ route('admin.compras.confirmar', $compra) }}" method="POST" onsubmit="return confirm('¿Deseas confirmar esta compra?')">
                @csrf
                <button type="submit" class="btn btn-outline-success btn-sm">Confirmar</button>
            </form>
        @endif
    @elseif ($compra->estado == Compra::CONFIRMADA)
        <form action="{{ route('admin.compras.recibir', $compra) }}" method="POST" onsubmit="return confirm('¿Confirmas que los productos fueron recibidos?')">
            @csrf
            <button type="submit" class="btn btn-outline-success btn-sm">Recibir</button>
        </form>
    @endif

    @if ($esAdmin && in_array((int) $compra->estado, [Compra::PENDIENTE, Compra::CONFIRMADA], true))
        <form action="{{ route('admin.compras.cancelar', $compra) }}" method="POST" onsubmit="return confirm('¿Deseas cancelar esta compra?')">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">Cancelar</button>
        </form>
    @endif

        @if ($esAdmin && (int) $compra->estado === Compra::RECIBIDA)
        <form action="{{ route('admin.compras.devolver', $compra) }}" method="POST" onsubmit="return confirm('¿Devolver esta compra al proveedor? Se descontarán las existencias.')">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">Devolver</button>
        </form>
    @endif
</div>