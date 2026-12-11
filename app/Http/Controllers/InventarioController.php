<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $productos = Producto::query()
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where(function ($subconsulta) use ($buscar) {
                    $subconsulta->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('categoria', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $totalProductos = Producto::count();
        $totalUnidades = Producto::sum('stock');
        $stockBajo = Producto::where('stock', '<=', 5)->count();

        return view('inventario.index', compact(
            'productos',
            'buscar',
            'totalProductos',
            'totalUnidades',
            'stockBajo'
        ));
    }

    public function actualizar(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'tipo' => ['required', 'in:entrada,salida'],
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $cantidad = (int) $datos['cantidad'];

        if ($datos['tipo'] === 'salida' && $cantidad > $producto->stock) {
            return back()->withErrors([
                'inventario' => 'No hay suficiente stock para registrar esa salida.'
            ]);
        }

        if ($datos['tipo'] === 'entrada') {
            $producto->increment('stock', $cantidad);
            $mensaje = 'Entrada registrada correctamente.';
        } else {
            $producto->decrement('stock', $cantidad);
            $mensaje = 'Salida registrada correctamente.';
        }

        return redirect()
            ->route('inventario.index')
            ->with('success', $mensaje);
    }
}