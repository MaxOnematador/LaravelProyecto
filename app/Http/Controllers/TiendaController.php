<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class TiendaController extends Controller
{
    // Página principal de productos (vista escritorio)
    public function index()
    {
        $productos = Producto::all();
        return view('joyeria.productos', compact('productos'));
    }

    // Página principal de productos (vista móvil)
    public function indexMovil()
    {
        $productos = Producto::all();
        return view('joyeria.views-movil.productos', compact('productos'));
    }

    // Vista de detalle de un producto (escritorio)
    public function show($id)
    {
        $producto = Producto::findOrFail($id);
        return view('joyeria.detalle', compact('producto'));
    }

    // Vista de detalle de un producto (móvil)
    public function showMovil($id)
    {
        $producto = Producto::findOrFail($id);
        return view('joyeria.views-movil.detalle', compact('producto'));
    }
}

