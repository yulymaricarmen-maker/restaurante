<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('titulo', 'Panel principal') | Restaurante La Familia</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    @stack('estilos')
</head>
<body>

    <div class="contenedor-sistema">

        <aside class="menu-lateral">

            <div class="logo-restaurante">
                <div class="logo-icono">LF</div>

                <div class="logo-texto">
                    <h2>LA FAMILIA</h2>
                    <p>Restaurante</p>
                </div>
            </div>

            <p class="menu-titulo">MENÚ PRINCIPAL</p>

            <a href="{{ route('dashboard') }}"
               class="menu-enlace {{ request()->routeIs('dashboard') ? 'activo' : '' }}">
                <span class="icono">⌂</span>
                <span>Dashboard</span>
            </a>

            <p class="menu-titulo">OPERACIONES</p>

            <a href="{{ route('ventas.index') }}" class="menu-enlace {{ request()->routeIs('ventas.*') ? 'activo' : '' }}">
                <span class="icono">V</span>
                <span>Ventas</span>
            </a>

            <a href="{{ route('pedidos.index') }}" class="menu-enlace {{ request()->routeIs('pedidos.*') ? 'activo' : '' }}"><span class="icono">P</span>
                <span>Pedidos</span>
            </a>

            <a href="{{ route('inventario.index') }}" class="menu-enlace {{ request()->routeIs('inventario.*') ? 'activo' : '' }}"><span class="icono">I</span>
                <span>Inventario</span>
            </a>

            <p class="menu-titulo">ADMINISTRACIÓN</p>

            <a href="{{ route('productos.index') }}"
               class="menu-enlace {{ request()->routeIs('productos.*') ? 'activo' : '' }}">
                <span class="icono">Pr</span>
                <span>Productos</span>
            </a>

            <a href="{{ route('usuarios.index') }}"
   class="menu-enlace {{ request()->routeIs('usuarios.*') ? 'activo' : '' }}">
    <span class="icono">U</span>
    <span>Usuarios</span>
</a>

            <a href="{{ route('reportes.index') }}"
   class="menu-enlace {{ request()->routeIs('reportes.*') ? 'activo' : '' }}">
    <span class="icono">R</span>
    <span>Reportes</span>
</a>

        </aside>

        <main class="contenido-principal">

            <header class="barra-superior">

                <h1>
    @if(request()->routeIs('pedidos.*'))
        Pedidos del restaurante
    @else
        @yield('encabezado', 'Dashboard')
    @endif
</h1>

                <div class="usuario-info">
                    <div>
                        <strong>Administrador</strong>
                        <p style="font-size: 11px; color: #777;">
                            Restaurante La Familia
                        </p>
                    </div>

                    <div class="usuario-avatar">A</div>
                </div>

            </header>

            <section class="contenido">
                @yield('contenido')
            </section>

        </main>

    </div>

    @stack('scripts')
</body>
</html>