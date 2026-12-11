@extends('layouts.app')

@section('titulo', 'Usuarios')
@section('encabezado', 'Administracion de usuarios')

@section('contenido')
<div class="contenedor">
    <h2>Usuarios del restaurante</h2>
    <p>Administra las cuentas y los permisos del personal.</p>

    @if (session('success'))
        <p class="alerta">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="alerta">{{ session('error') }}</p>
    @endif

    <p><a href="{{ route('usuarios.create') }}">+ Nuevo usuario</a></p>

    <form method="GET" action="{{ route('usuarios.index') }}">
        <label>Buscar por nombre o correo:</label>
        <input type="text" name="buscar" value="{{ $buscar }}">
        <button type="submit">Buscar</button>
        <a href="{{ route('usuarios.index') }}">Limpiar</a>
    </form>

    <h3>Listado de usuarios</h3>

    <table>
        <thead>
            <tr>
                <th>N.º</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ ucfirst($usuario->rol) }}</td>
                    <td>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</td>
                    <td>
                        <a href="{{ route('usuarios.edit', $usuario) }}">Editar</a>

                        @if ($usuario->id !== auth()->id())
                            <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        @else
                            <span>Tu cuenta</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay usuarios registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $usuarios->links() }}
</div>
@endsection