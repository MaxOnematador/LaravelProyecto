<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class CarritoController extends Controller
{
    // Escritorio
    public function index()
    {
        $carrito = session()->get('carrito', []);
        $total = array_sum(array_column($carrito, 'subtotal'));
        return view('joyeria.carrito', compact('carrito', 'total'));
    }

    // Móvil
    public function indexMovil()
    {
        $carrito = session()->get('carrito', []);
        $total = array_sum(array_column($carrito, 'subtotal'));
        return view('joyeria.views-movil.carrito', compact('carrito', 'total'));
    }

    // Escritorio
    public function agregar($id)
    {
        $producto = Producto::findOrFail($id);
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad']++;
            $carrito[$id]['subtotal'] = $carrito[$id]['cantidad'] * $producto->precio;
        } else {
            $carrito[$id] = [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'cantidad' => 1,
                'subtotal' => $producto->precio,
                'imagen' => $producto->imagen
            ];
        }

        session()->put('carrito', $carrito);
        return redirect()->back()->with('success', 'Producto agregado al carrito.');
    }

    // Móvil
    public function agregarMovil($id)
    {
        $this->agregar($id);
        return redirect()->route('carrito.index.movil')->with('success', 'Producto agregado al carrito.');
    }

    // Escritorio
    public function eliminar($id)
    {
        $carrito = session()->get('carrito', []);
        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }
        return redirect()->back()->with('success', 'Producto eliminado del carrito.');
    }

    // Móvil
    public function eliminarMovil($id)
    {
        $this->eliminar($id);
        return redirect()->route('carrito.index.movil')->with('success', 'Producto eliminado del carrito.');
    }

    // Escritorio
    public function vaciar()
    {
        session()->forget('carrito');
        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado.');
    }

    // Móvil
    public function vaciarMovil()
    {
        $this->vaciar();
        return redirect()->route('carrito.index.movil')->with('success', 'Carrito vaciado.');
    }
}
