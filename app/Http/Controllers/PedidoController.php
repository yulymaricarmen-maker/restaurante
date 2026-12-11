<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with(['producto', 'usuario'])
            ->latest()
            ->paginate(10);

        $totalPedidos = Pedido::count();
        $pendientes = Pedido::where('estado', 'Pendiente')->count();
        $importeTotal = Pedido::sum('total');

        return view('pedidos.index', compact(
            'pedidos', 'totalPedidos', 'pendientes', 'importeTotal'
        ));
    }

    public function create()
    {
        $productos = Producto::where('estado', true)
            ->where('stock', '>', 0)
            ->orderBy('nombre')
            ->get();

        return view('pedidos.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cliente' => ['required', 'string', 'max:120'],
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $producto = Producto::findOrFail($datos['producto_id']);

        if (!$producto->estado || $datos['cantidad'] > $producto->stock) {
            return back()->withErrors([
                'pedido' => 'El producto no está disponible o no tiene stock suficiente.'
            ])->withInput();
        }

        $precio = (float) $producto->precio;
        $cantidad = (int) $datos['cantidad'];

        Pedido::create([
            'cliente' => $datos['cliente'],
            'producto_id' => $producto->id,
            'user_id' => auth()->id(),
            'cantidad' => $cantidad,
            'precio_unitario' => $precio,
            'total' => round($precio * $cantidad, 2),
            'estado' => 'Pendiente',
        ]);

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido registrado correctamente.');
    }

    public function actualizarEstado(Request $request, Pedido $pedido)
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:Pendiente,Preparando,Entregado,Cancelado'],
        ]);

        try {
            DB::transaction(function () use ($pedido, $datos) {
                $pedido = Pedido::whereKey($pedido->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($datos['estado'] === 'Entregado') {

                    if (!$pedido->stock_descontado) {
                        $producto = Producto::whereKey($pedido->producto_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        if ($producto->stock < $pedido->cantidad) {
                            throw new \RuntimeException(
                                'No hay stock suficiente para entregar este pedido.'
                            );
                        }

                        $producto->decrement('stock', $pedido->cantidad);
                        $pedido->stock_descontado = true;
                    }

                    if (!$pedido->venta()->exists()) {
                        Venta::create([
                            'pedido_id' => $pedido->id,
                            'producto_id' => $pedido->producto_id,
                            'user_id' => $pedido->user_id ?? auth()->id(),
                            'cantidad' => $pedido->cantidad,
                            'precio_unitario' => $pedido->precio_unitario,
                            'total' => $pedido->total,
                        ]);
                    }
                }

                $pedido->estado = $datos['estado'];
                $pedido->save();
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['pedido' => $e->getMessage()]);
        }

        return redirect()->route('pedidos.index')
            ->with('success', 'Estado del pedido actualizado correctamente.');
    }
}
