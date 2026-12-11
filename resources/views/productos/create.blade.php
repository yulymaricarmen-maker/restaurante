@extends('layouts.app')

@section('titulo', 'Registrar producto')
@section('encabezado', 'Registrar producto')

@section('contenido')

<div class="encabezado-pagina">
    <div>
        <h2>Nuevo producto</h2>
        <p>Completa los datos para registrar un producto en el restaurante.</p>
    </div>

    <a href="{{ route('productos.index') }}" class="btn btn-secundario">
        Volver
    </a>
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

    <form action="{{ route('productos.store') }}" method="POST">
        @csrf

        <div class="formulario-grid">
            <div class="campo">
                <label for="nombre">Nombre del producto *</label>
                <input type="text" id="nombre" name="nombre"
                       value="{{ old('nombre') }}"
                       placeholder="Ejemplo: Arroz" required>
            </div>

            <div class="campo">
                <label for="categoria">Categoría *</label>
                <input type="text" id="categoria" name="categoria"
                       value="{{ old('categoria') }}"
                       placeholder="Ejemplo: Abarrotes" required>
            </div>

            <div class="campo">
                <label for="precio">Precio de venta (S/) *</label>
                <input
                    type="text"
                    id="precio"
                    name="precio"
                    value="{{ old('precio') }}"
                    inputmode="decimal"
                    placeholder="Ejemplo: 4.50"
                    autocomplete="off"
                    oninput="this.value = this.value.replace(',', '.').replace(/[^0-9.]/g, '')"
                    required
                >
                <small>Escribe el precio con dos decimales. Ejemplo: 4.50</small>
            </div>

            <div class="campo">
                <label for="stock">Cantidad disponible *</label>
                <input type="number" id="stock" name="stock"
                       value="{{ old('stock', 0) }}"
                       min="0" step="1" required>
            </div>

            <div class="campo">
                <label for="estado">Estado *</label>
                <select id="estado" name="estado" required>
                    <option value="1" {{ old('estado', '1') == '1' ? 'selected' : '' }}>
                        Activo
                    </option>
                    <option value="0" {{ old('estado') === '0' ? 'selected' : '' }}>
                        Inactivo
                    </option>
                </select>
            </div>

            <div class="campo campo-completo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion"
                          rows="4"
                          placeholder="Describe el producto...">{{ old('descripcion') }}</textarea>
            </div>
        </div>

        <div class="acciones-formulario">
            <button type="submit" class="btn btn-primario">
                Guardar producto
            </button>

            <a href="{{ route('productos.index') }}" class="btn btn-secundario">
                Cancelar
            </a>
        </div>
    </form>
</div>

@endsection