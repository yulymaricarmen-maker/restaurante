<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Pedido;
use App\Models\Producto;

class ReporteController extends Controller
{
    public function index()
    {
        $totalVentas = Venta::count();
        $ingresosVentas = Venta::sum('total');

        $totalPedidos = Pedido::count();
        $pedidosPendientes = Pedido::where('estado', 'Pendiente')->count();
        $pedidosPreparando = Pedido::where('estado', 'Preparando')->count();
        $pedidosEntregados = Pedido::where('estado', 'Entregado')->count();
        $pedidosCancelados = Pedido::where('estado', 'Cancelado')->count();
        $importePedidos = Pedido::sum('total');

        $totalProductos = Producto::count();
        $unidadesDisponibles = Producto::sum('stock');
        $productosStockBajo = Producto::where('stock', '<=', 5)->count();

        $ventas = Venta::with(['producto', 'usuario'])
            ->latest()
            ->take(10)
            ->get();

        $pedidos = Pedido::with(['producto', 'usuario'])
            ->latest()
            ->take(10)
            ->get();

        $productos = Producto::where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        return view('reportes.index', compact(
            'totalVentas',
            'ingresosVentas',
            'totalPedidos',
            'pedidosPendientes',
            'pedidosPreparando',
            'pedidosEntregados',
            'pedidosCancelados',
            'importePedidos',
            'totalProductos',
            'unidadesDisponibles',
            'productosStockBajo',
            'ventas',
            'pedidos',
            'productos'
        ));
    }
}