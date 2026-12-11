@extends('layouts.app')

@section('titulo', 'Registrar venta')
@section('encabezado', 'Registrar venta')

@section('contenido')

<div class="encabezado-pagina">
    <div>
        <h2>Nueva venta</h2>
        <p>Selecciona el producto y la cantidad que deseas vender.</p>
    </div>
    <a href="{{ route('ventas.index') }}" class="btn btn-secundario">Volver</a>
</div>

<div class="panel">
    <div class="panel-encabezado">
        <h3>Datos de la venta</h3>
    </div>

    @if($errors->any())
        <div class="alerta alerta-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if($productos->isEmpty())
        <p>No hay productos activos con stock disponible. Registra productos o ingresa mercadería al inventario.</p>
    @else
        <form action="{{ route('ventas.store') }}" method="POST">
            @csrf

            <div class="formulario-grid">
                <div class="campo campo-completo">
                    <label for="producto_id">Producto *</label>
                    <select name="producto_id" id="producto_id" required>
                        <option value="">Selecciona un producto</option>
                        @foreach($productos as $producto)
                            <option value="{{ $producto->id }}"
                                {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                {{ $producto->nombre }} |
                                S/ {{ number_format((float) $producto->precio, 2) }} |
                                Stock: {{ $producto->stock }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo">
                    <label for="cantidad">Cantidad a vender *</label>
                    <input type="number" name="cantidad" id="cantidad"
                           min="1" step="1" value="{{ old('cantidad', 1) }}" required>
                </div>
            </div>

            <div class="acciones-formulario">
                <button type="submit" class="btn btn-primario">
                    Registrar venta
                </button>
                <a href="{{ route('ventas.index') }}" class="btn btn-secundario">
                    Cancelar
                </a>
            </div>
        </form>
    @endif
</div>

@endsection