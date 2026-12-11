@extends('layouts.app')

@section('titulo', 'Editar usuario')
@section('encabezado', 'Editar usuario')

@section('contenido')
<div class="contenedor">
    <h2>Modificar datos del usuario</h2>

    @if ($errors->any())
        <div class="alerta">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
        @csrf
        @method('PUT')

        <p>
            <label>Nombre completo *</label><br>
            <input type="text" name="name" value="{{ old('name', $usuario->name) }}" required>
        </p>

        <p>
            <label>Correo electrónico *</label><br>
            <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required>
        </p>

        <p>
            <label>Nueva contraseña</label><br>
            <input type="password" name="password" minlength="8">
            <small>Déjala vacía si deseas conservar la contraseña actual.</small>
        </p>

        <p>
            <label>Rol *</label><br>
            <select name="rol" required>
                <option value="administrador" {{ old('rol', $usuario->rol) == 'administrador' ? 'selected' : '' }}>Administrador</option>
                <option value="cajero" {{ old('rol', $usuario->rol) == 'cajero' ? 'selected' : '' }}>Cajero</option>
                <option value="mozo" {{ old('rol', $usuario->rol) == 'mozo' ? 'selected' : '' }}>Mozo</option>
            </select>
        </p>

        <p>
            <label>Estado *</label><br>
            <select name="activo" required>
                <option value="1" {{ old('activo', $usuario->activo) == '1' ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ old('activo', $usuario->activo) == '0' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </p>

        <button type="submit">Guardar cambios</button>
        <a href="{{ route('usuarios.index') }}">Cancelar</a>
    </form>
</div>
@endsection