@extends('layouts.app')

@section('titulo', 'Nuevo pedido')
@section('encabezado', 'Registrar nuevo pedido')

@section('contenido')
<div class="contenedor">
    <h2>Registrar nuevo pedido</h2>
    <p>Completa los datos del cliente y selecciona el producto solicitado.</p>

    @if ($errors->any())
        <div class="alerta">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('pedidos.store') }}">
        @csrf

        <p>
            <label>Nombre del cliente *</label><br>
            <input type="text" name="cliente" value="{{ old('cliente') }}" required maxlength="120">
        </p>

        <p>
            <label>Producto *</label><br>
            <select name="producto_id" required>
                <option value="">Seleccionar producto</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}" {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                        {{ $producto->nombre }} - S/ {{ number_format($producto->precio, 2) }} (Stock: {{ $producto->stock }})
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Cantidad *</label><br>
            <input type="number" name="cantidad" min="1" value="{{ old('cantidad', 1) }}" required>
        </p>

        @if ($productos->isEmpty())
            <p>No hay productos activos con stock disponible.</p>
        @endif

        <button type="submit" {{ $productos->isEmpty() ? 'disabled' : '' }}>Registrar pedido</button>
        <a href="{{ route('pedidos.index') }}">Cancelar</a>
    </form>
</div>
@endsection