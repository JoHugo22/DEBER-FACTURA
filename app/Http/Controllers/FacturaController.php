<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
    {
        $validated = $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'nombre_producto' => 'required|string|max:255',
            'cantidad' => 'required|numeric|min:1',
            'precio_unitario' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0',
        ]);

        $cantidad = $validated['cantidad'];
        $precio_unitario = $validated['precio_unitario'];
        $subtotal = $cantidad * $precio_unitario;

        $iva_porcentaje = $validated['iva'] ?? 12;
        $iva_valor = $subtotal * ($iva_porcentaje / 100);
        $total = $subtotal + $iva_valor;

        return view('factura_resultado', [
            'nombre_cliente' => $validated['nombre_cliente'],
            'nombre_producto' => $validated['nombre_producto'],
            'cantidad' => $cantidad,
            'precio_unitario' => $precio_unitario,
            'subtotal' => $subtotal,
            'iva_porcentaje' => $iva_porcentaje,
            'iva_valor' => $iva_valor,
            'total' => $total,
        ]);
    }
}
