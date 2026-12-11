@extends('layouts.app')

@section('titulo', 'Nuevo usuario')
@section('encabezado', 'Registrar usuario')

@section('contenido')
<div class="contenedor">
    <h2>Registrar nuevo usuario</h2>

    @if ($errors->any())
        <div class="alerta">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf

        <p>
            <label>Nombre completo *</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </p>

        <p>
            <label>Correo electrónico *</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </p>

        <p>
            <label>Contraseña *</label><br>
            <input type="password" name="password" required minlength="8">
            <small>Mínimo 8 caracteres.</small>
        </p>

        <p>
            <label>Rol *</label><br>
            <select name="rol" required>
                <option value="administrador">Administrador</option>
                <option value="cajero" selected>Cajero</option>
                <option value="mozo">Mozo</option>
            </select>
        </p>

        <p>
            <label>Estado *</label><br>
            <select name="activo" required>
                <option value="1" selected>Activo</option>
                <option value="0">Inactivo</option>
            </select>
        </p>

        <button type="submit">Guardar usuario</button>
        <a href="{{ route('usuarios.index') }}">Cancelar</a>
    </form>
</div>
@endsection