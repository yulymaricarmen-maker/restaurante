@extends('layouts.app')

@section('titulo', 'Inventario')
@section('encabezado', 'Control de inventario')

@section('contenido')

<div class="encabezado-pagina">
    <div>
        <h2>Inventario del restaurante</h2>
        <p>Controla las entradas, salidas y existencias de tus productos.</p>
    </div>
    <a href="{{ route('productos.index') }}" class="btn btn-secundario">
        Ver productos
    </a>
</div>

@if(session('success'))
    <div class="alerta alerta-exito">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alerta alerta-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="tarjetas-resumen">
    <div class="tarjeta">
        <h3>Productos registrados</h3>
        <h2>{{ $totalProductos }}</h2>
    </div>

    <div class="tarjeta">
        <h3>Unidades disponibles</h3>
        <h2>{{ $totalUnidades }}</h2>
    </div>

    <div class="tarjeta">
        <h3>Stock bajo o agotado</h3>
        <h2>{{ $stockBajo }}</h2>
    </div>
</div>

<div class="panel">
    <div class="panel-encabezado">
        <h3>Existencias y movimientos</h3>
    </div>

    <form action="{{ route('inventario.index') }}" method="GET" class="formulario-busqueda">
        <input
            type="text"
            name="buscar"
            placeholder="Buscar producto o categoría..."
            value="{{ $buscar }}"
        >
        <button type="submit" class="btn btn-primario">Buscar</button>
        <a href="{{ route('inventario.index') }}" class="btn btn-secundario">Limpiar</a>
    </form>

    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Stock actual</th>
                    <th>Estado del stock</th>
                    <th>Registrar movimiento</th>
                </tr>
            </thead>

            <tbody>
                @forelse($productos as $producto)
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria }}</td>
                        <td>{{ $producto->stock }} unidades</td>
                        <td>
                            @if($producto->stock == 0)
                                <span class="estado estado-pendiente">Agotado</span>
                            @elseif($producto->stock <= 5)
                                <span class="estado estado-pendiente">Stock bajo</span>
                            @else
                                <span class="estado estado-activo">Disponible</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('inventario.actualizar', $producto) }}" method="POST">
                                @csrf

                                <select name="tipo" required>
                                    <option value="entrada">Entrada</option>
                                    <option value="salida">Salida</option>
                                </select>

                                <input
                                    type="number"
                                    name="cantidad"
                                    min="1"
                                    step="1"
                                    placeholder="Cantidad"
                                    required
                                >

                                <button type="submit" class="btn btn-primario">
                                    Registrar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            No hay productos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="paginacion">
        {{ $productos->links() }}
    </div>
</div>

@endsection