@extends('layouts.app')

@section('titulo', 'Ventas')
@section('encabezado', 'Gestión de ventas')

@section('contenido')

<div class="encabezado-pagina">
    <div>
        <h2>Ventas del restaurante</h2>
        <p>Consulta las ventas registradas y sus importes.</p>
    </div>
    <a href="{{ route('ventas.create') }}" class="btn btn-primario">
        + Nueva venta
    </a>
</div>

@if(session('success'))
    <div class="alerta alerta-exito">{{ session('success') }}</div>
@endif

<div class="tarjetas-resumen">
    <div class="tarjeta">
        <h3>Ventas registradas</h3>
        <h2>{{ $cantidadVentas }}</h2>
    </div>
    <div class="tarjeta">
        <h3>Importe acumulado</h3>
        <h2>S/ {{ number_format((float) $totalVentas, 2) }}</h2>
    </div>
</div>

<div class="panel">
    <div class="panel-encabezado">
        <h3>Historial de ventas</h3>
    </div>

    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>N.º</th>
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unitario</th>
                    <th>Total</th>
                    <th>Registrado por</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $venta)
                    <tr>
                        <td>{{ $venta->id }}</td>
                        <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $venta->producto->nombre ?? 'Producto no disponible' }}</td>
                        <td>{{ $venta->cantidad }}</td>
                        <td>S/ {{ number_format((float) $venta->precio_unitario, 2) }}</td>
                        <td>S/ {{ number_format((float) $venta->total, 2) }}</td>
                        <td>{{ $venta->usuario->name ?? 'Usuario no disponible' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;">
                            Todavía no hay ventas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="paginacion">
        {{ $ventas->links() }}
    </div>
</div>

@endsection