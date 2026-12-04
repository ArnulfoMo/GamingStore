<form method="GET" action="{{ $accion }}" class="row g-2 align-items-end mb-3">
    <div class="col-sm-8 col-lg-5">
        <label for="buscar-admin" class="form-label">Buscar</label>
        <input id="buscar-admin" type="search" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="{{ $placeholder ?? 'Nombre o dato relacionado' }}">
    </div>
    <div class="col-auto"><button type="submit" class="btn btn-primary">Buscar</button></div>
    @if (request()->filled('buscar'))
        <div class="col-auto"><a href="{{ $accion }}" class="btn btn-outline-secondary">Limpiar</a></div>
    @endif
</form>
