<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'cliente', 'producto_id', 'user_id', 'cantidad',
        'precio_unitario', 'total', 'estado', 'stock_descontado'
    ];

    protected function casts(): array
    {
        return [
            'precio_unitario' => 'decimal:2',
            'total' => 'decimal:2',
            'stock_descontado' => 'boolean',
        ];
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function venta()
    {
        return $this->hasOne(Venta::class);
    }
}