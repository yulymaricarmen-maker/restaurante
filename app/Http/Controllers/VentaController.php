<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['producto', 'usuario'])
            ->orderByDesc('id')
            ->paginate(10);

        $totalVentas = Venta::sum('total');
        $cantidadVentas = Venta::count();

        return view('ventas.index', compact(
            'ventas',
            'totalVentas',
            'cantidadVentas'
        ));
    }

    public function create()
    {
        $productos = Producto::where('estado', true)
            ->where('stock', '>', 0)
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($datos) {
            $producto = Producto::whereKey($datos['producto_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $cantidad = (int) $datos['cantidad'];

            if (!$producto->estado) {
                throw ValidationException::withMessages([
                    'producto_id' => 'El producto está inactivo.'
                ]);
            }

            if ($cantidad > $producto->stock) {
                throw ValidationException::withMessages([
                    'cantidad' => 'No hay suficiente stock disponible.'
                ]);
            }

            $precio = (float) $producto->precio;
            $total = round($precio * $cantidad, 2);

            Venta::create([
                'producto_id' => $producto->id,
                'user_id' => Auth::id(),
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'total' => $total,
            ]);

            $producto->decrement('stock', $cantidad);
        });

        return redirect()
            ->route('ventas.index')
            ->with('success', 'Venta registrada y stock actualizado correctamente.');
    }
}