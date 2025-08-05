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
            'cliente' => 'required|string',
            'producto' => 'required|string',
            'cantidad' => 'required|numeric|min:1',
            'precio' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0',
        ]);

        $cliente = $validated['cliente'];
        $producto = $validated['producto'];
        $cantidad = $validated['cantidad'];
        $precio = $validated['precio'];
        $iva = $validated['iva'] ?? 12;

        $subtotal = $cantidad * $precio;
        $iva_monto = $subtotal * ($iva / 100);
        $total = $subtotal + $iva_monto;

        $resultado = [
            'cliente' => $cliente,
            'producto' => $producto,
            'cantidad' => $cantidad,
            'precio' => $precio,
            'subtotal' => $subtotal,
            'iva' => $iva,
            'iva_monto' => $iva_monto,
            'total' => $total,
        ];

        return redirect('/factura')->with('resultado', $resultado);
    }
}
