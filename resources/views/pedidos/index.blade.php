@extends('layouts.app')

@section('encabezado', 'Pedidos del restaurante')

@section('contenido')
<div class="contenedor">
    <h2>Pedidos del restaurante</h2>
    <p>Registra pedidos y consulta su estado.</p>

    @if (session('success'))
        <p class="mensaje-exito">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p class="alerta">{{ $errors->first() }}</p>
    @endif

    <p><a href="{{ route('pedidos.create') }}">+ Nuevo pedido</a></p>

    <div class="resumen">
        <p><strong>Pedidos registrados:</strong> {{ $totalPedidos }}</p>
        <p><strong>Pendientes:</strong> {{ $pendientes }}</p>
        <p><strong>Importe acumulado:</strong> S/ {{ number_format($importeTotal, 2) }}</p>
    </div>

    <h3>Historial de pedidos</h3>

    <table>
        <thead>
            <tr>
                <th>N.º</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Actualizar estado</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($pedidos as $pedido)
            <tr>
                <td>{{ $pedido->id }}</td>
                <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $pedido->cliente }}</td>
                <td>{{ $pedido->producto->nombre ?? 'Producto no disponible' }}</td>
                <td>{{ $pedido->cantidad }}</td>
                <td>S/ {{ number_format($pedido->total, 2) }}</td>
                <td>{{ $pedido->estado }}</td>
                <td>
                    <form method="POST" action="{{ route('pedidos.estado', $pedido) }}">
                        @csrf
                        <select name="estado">
                            @foreach (['Pendiente', 'Preparando', 'Entregado', 'Cancelado'] as $estado)
                                <option value="{{ $estado }}" {{ $pedido->estado === $estado ? 'selected' : '' }}>
                                    {{ $estado }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit">Guardar</button>
                    </form>
                    @if ($pedido->stock_descontado)
                        <small>Stock descontado</small>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8">Todavía no hay pedidos registrados.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $pedidos->links() }}
</div>
@endsection