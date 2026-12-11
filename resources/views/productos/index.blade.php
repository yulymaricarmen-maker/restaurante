@extends('layouts.app')

@section('titulo', 'Productos')
@section('encabezado', 'Gestión de productos')

@section('contenido')

<div class="encabezado-pagina">
    <div>
        <h2>Productos del restaurante</h2>
        <p>Administra los productos, precios y existencias.</p>
    </div>

    <a href="{{ route('productos.create') }}" class="btn btn-primario">
        + Nuevo producto
    </a>
</div>

@if(session('success'))
    <div class="alerta alerta-exito">
        {{ session('success') }}
    </div>
@endif

<div class="panel">

    <div class="panel-encabezado">
        <h3>Listado de productos</h3>
    </div>

    <form action="{{ route('productos.index') }}" method="GET" class="formulario-busqueda">
        <input
            type="text"
            name="buscar"
            placeholder="Buscar por nombre o categoría..."
            value="{{ $buscar }}"
        >

        <button type="submit" class="btn btn-primario">
            Buscar
        </button>

        <a href="{{ route('productos.index') }}" class="btn btn-secundario">
            Limpiar
        </a>
    </form>

    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>N.º</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria }}</td>
                        <td>S/ {{ number_format($producto->precio, 2) }}</td>
                        <td>{{ $producto->stock }}</td>

                        <td>
                            @if($producto->estado)
                                <span class="estado estado-activo">Activo</span>
                            @else
                                <span class="estado estado-pendiente">Inactivo</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('productos.show', $producto) }}" class="btn btn-secundario">
                                Ver
                            </a>

                            <a href="{{ route('productos.edit', $producto) }}" class="btn btn-secundario">
                                Editar
                            </a>

                            <form action="{{ route('productos.destroy', $producto) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('¿Estás segura de eliminar este producto?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-peligro">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;">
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
