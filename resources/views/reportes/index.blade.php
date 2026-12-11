@extends('layouts.app')

@section('titulo', 'Reportes')
@section('encabezado', 'Reportes del restaurante')

@section('contenido')
<div class="contenedor">
    <h2>Reportes del restaurante</h2>
    <p>Resumen general de ventas, pedidos e inventario.</p>

    <h3>Reporte de ventas</h3>
    <p>Ventas registradas: <strong>{{ $totalVentas }}</strong></p>
    <p>Ingresos por ventas: <strong>S/ {{ number_format($ingresosVentas, 2) }}</strong></p>

    <h3>Reporte de pedidos</h3>
    <p>Pedidos registrados: <strong>{{ $totalPedidos }}</strong></p>
    <p>Pendientes: <strong>{{ $pedidosPendientes }}</strong></p>
    <p>En preparación: <strong>{{ $pedidosPreparando }}</strong></p>
    <p>Entregados: <strong>{{ $pedidosEntregados }}</strong></p>
    <p>Cancelados: <strong>{{ $pedidosCancelados }}</strong></p>
    <p>Importe de pedidos: <strong>S/ {{ number_format($importePedidos, 2) }}</strong></p>

    <h3>Reporte de inventario</h3>
    <p>Productos registrados: <strong>{{ $totalProductos }}</strong></p>
    <p>Unidades disponibles: <strong>{{ $unidadesDisponibles }}</strong></p>
    <p>Productos con stock bajo o agotado: <strong>{{ $productosStockBajo }}</strong></p>

    <h3>Últimas ventas</h3>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ventas as $venta)
                <tr>
                    <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $venta->producto->nombre ?? 'Producto eliminado' }}</td>
                    <td>{{ $venta->cantidad }}</td>
                    <td>S/ {{ number_format($venta->total, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Todavía no hay ventas registradas.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Últimos pedidos</h3>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pedidos as $pedido)
                <tr>
                    <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $pedido->cliente }}</td>
                    <td>{{ $pedido->producto->nombre ?? 'Producto eliminado' }}</td>
                    <td>{{ $pedido->cantidad }}</td>
                    <td>S/ {{ number_format($pedido->total, 2) }}</td>
                    <td>{{ $pedido->estado }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Todavía no hay pedidos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Productos con stock bajo o agotado</h3>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Stock actual</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productos as $producto)
                <tr>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->stock }} unidades</td>
                </tr>
            @empty
                <tr><td colspan="2">No hay productos con stock bajo.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection