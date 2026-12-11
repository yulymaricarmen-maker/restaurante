
@extends('layouts.app')

@section('titulo', 'Panel principal')
@section('encabezado', 'Panel principal')

@section('contenido')

    <div class="encabezado-pagina">
        <h2>Bienvenido a Restaurante La Familia</h2>
        <p>Resumen general de las operaciones del restaurante.</p>
    </div>

    <!-- TARJETAS DE RESUMEN -->
    <div class="tarjetas-resumen">

        <div class="tarjeta">
            <div class="tarjeta-icono">💰</div>
            <h3>Ventas del día</h3>
            <div class="valor">S/ 0.00</div>
            <p class="detalle">Total registrado hoy</p>
        </div>

        <div class="tarjeta">
            <div class="tarjeta-icono">📋</div>
            <h3>Pedidos pendientes</h3>
            <div class="valor">0</div>
            <p class="detalle">Pedidos por atender</p>
        </div>

        <div class="tarjeta">
            <div class="tarjeta-icono">📦</div>
            <h3>Productos registrados</h3>
            <div class="valor">0</div>
            <p class="detalle">Productos en el sistema</p>
        </div>

        <div class="tarjeta">
            <div class="tarjeta-icono">👥</div>
            <h3>Usuarios registrados</h3>
            <div class="valor">1</div>
            <p class="detalle">Usuario inicial de prueba</p>
        </div>

    </div>

    <!-- ACTIVIDAD RECIENTE -->
    <div class="panel">

        <div class="panel-encabezado">
            <h3>Actividad reciente</h3>
            <span class="estado estado-pendiente">En preparación</span>
        </div>

        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Operación</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Ventas</td>
                        <td>Aún no hay ventas registradas.</td>
                        <td>—</td>
                        <td>
                            <span class="estado estado-pendiente">
                                Sin registros
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>Pedidos</td>
                        <td>Aún no hay pedidos registrados.</td>
                        <td>—</td>
                        <td>
                            <span class="estado estado-pendiente">
                                Sin registros
                            </span>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

    </div>

    <!-- INFORMACIÓN DEL SISTEMA -->
    <div class="panel">
        <div class="panel-encabezado">
            <h3>Información del sistema</h3>
        </div>

        <p>
            <strong>Empresa:</strong> Restaurante La Familia
        </p>

        <p>
            <strong>Plataforma:</strong> Sistema web de gestión
        </p>

        <p>
            <strong>Procesos principales:</strong>
            Ventas, pedidos e inventario.
        </p>

    </div>

@endsection
