@extends('layouts.app')

@section('titulo', 'Detalle del producto')
@section('encabezado', 'Detalle del producto')

@section('contenido')

<div class="encabezado-pagina">
    <div>
        <h2>{{ $producto->nombre }}</h2>
        <p>Información completa del producto registrado.</p>
    </div>
    <a href="{{ route('productos.index') }}" class="btn btn-secundario">Volver al listado</a>
</div>

<div class="panel">
    <div class="panel-encabezado">
        <h3>Datos del producto</h3>
    </div>

    <div class="formulario-grid">
        <div class="campo">
            <label>Nombre</label>
            <p>{{ $producto->nombre }}</p>
        </div>

        <div class="campo">
            <label>Categoría</label>
            <p>{{ $producto->categoria }}</p>
        </div>

        <div class="campo">
            <label>Precio de venta</label>
            <p>S/ {{ number_format((float) $producto->precio, 2) }}</p>
        </div>

        <div class="campo">
            <label>Stock disponible</label>
            <p>{{ $producto->stock }} unidades</p>
        </div>

        <div class="campo">
            <label>Estado</label>
            <p>{{ $producto->estado ? 'Activo' : 'Inactivo' }}</p>
        </div>

        <div class="campo campo-completo">
            <label>Descripción</label>
            <p>{{ $producto->descripcion ?: 'Sin descripción' }}</p>
        </div>
    </div>

    <div class="acciones-formulario">
        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-primario">Editar producto</a>
        <a href="{{ route('productos.index') }}" class="btn btn-secundario">Regresar</a>
    </div>
</div>

@endsection