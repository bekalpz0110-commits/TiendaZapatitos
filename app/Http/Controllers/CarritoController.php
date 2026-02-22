<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarritoController extends Controller
{
    // Muestra el carrito
    public function index()
    {
        $carrito = session()->get('carrito', []);
        $total = array_sum(array_column($carrito, 'precio'));
        return view('carrito', compact('carrito', 'total'));
    }

    // Agrega un producto al carrito
    public function agregar(Request $request)
    {
        $carrito = session()->get('carrito', []);

        $carrito[] = [
            'nombre' => $request->nombre,
            'precio' => $request->precio,
            'imagen' => $request->imagen,
            'talla'  => $request->talla, // ← talla agregada
        ];

        session()->put('carrito', $carrito);

        return redirect()->back()->with('mensaje', '¡Producto agregado al carrito!');
    }

    // Elimina un producto del carrito
    public function eliminar(Request $request)
    {
        $carrito = session()->get('carrito', []);
        unset($carrito[$request->index]);
        session()->put('carrito', array_values($carrito));

        return redirect()->route('carrito.index');
    }
}
