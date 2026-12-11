@extends('layouts.app')

@section('titulo', 'Editar producto')
@section('encabezado', 'Editar producto')

@section('contenido')

<div class="encabezado-pagina">
    <div>
        <h2>Editar producto</h2>
        <p>Actualiza la información y las existencias del producto.</p>
    </div>
    <a href="{{ route('productos.index') }}" class="btn btn-secundario">Volver</a>
</div>

<div class="panel">
    <div class="panel-encabezado">
        <h3>Información del producto</h3>
    </div>

    @if($errors->any())
        <div class="alerta alerta-error">
            <strong>Revisa los siguientes campos:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('productos.update', $producto) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="formulario-grid">
            <div class="campo">
                <label for="nombre">Nombre del producto *</label>
                <input type="text" id="nombre" name="nombre"
                       value="{{ old('nombre', $producto->nombre) }}" required>
            </div>

            <div class="campo">
                <label for="categoria">Categoría *</label>
                <input type="text" id="categoria" name="categoria"
                       value="{{ old('categoria', $producto->categoria) }}" required>
            </div>

            <div class="campo">
                <label for="precio">Precio de venta (S/) *</label>
                <input type="text" id="precio" name="precio"
                       value="{{ old('precio', $producto->precio) }}"
                       inputmode="decimal" placeholder="Ejemplo: 7.50"
                       oninput="this.value = this.value.replace(',', '.').replace(/[^0-9.]/g, '')"
                       required>
            </div>

            <div class="campo">
                <label for="stock">Cantidad disponible *</label>
                <input type="number" id="stock" name="stock"
                       value="{{ old('stock', $producto->stock) }}"
                       min="0" step="1" required>
            </div>

            <div class="campo">
                <label for="estado">Estado *</label>
                <select id="estado" name="estado" required>
                    <option value="1" {{ old('estado', $producto->estado ? '1' : '0') == '1' ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('estado', $producto->estado ? '1' : '0') == '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="campo campo-completo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $producto->descripcion) }}</textarea>
            </div>
        </div>

        <div class="acciones-formulario">
            <button type="submit" class="btn btn-primario">Guardar cambios</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
</div>

@endsection