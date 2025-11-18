<?php
namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\CompraDetalle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CheckoutController extends Controller
{
    // -----------------------------------
    // MOSTRAR FORMULARIO - Escritorio
    // -----------------------------------
    public function mostrarFormulario()
    {
        $carrito = session()->get('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        $total = array_sum(array_column($carrito, 'subtotal'));
        return view('joyeria.checkout', compact('carrito', 'total'));
    }

    // -----------------------------------
    // MOSTRAR FORMULARIO - Móvil
    // -----------------------------------
    public function mostrarFormularioMovil()
    {
        $carrito = session()->get('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('carrito.index.movil')->with('error', 'Tu carrito está vacío.');
        }

        $total = array_sum(array_column($carrito, 'subtotal'));
        return view('joyeria.views-movil.checkout', compact('carrito', 'total'));
    }

    // -----------------------------------
    // PROCESAR PEDIDO - Escritorio
    // -----------------------------------
    public function procesarPedido(Request $request)
    {
        return $this->procesar($request, 'joyeria.confirmacion', 'carrito.index');
    }

    // -----------------------------------
    // PROCESAR PEDIDO - Móvil
    // -----------------------------------
    public function procesarPedidoMovil(Request $request)
    {
        return $this->procesar($request, 'joyeria.views-movil.confirmacion', 'carrito.index.movil');
    }

    // -----------------------------------
    // FUNCION INTERNA DE PROCESO DE PEDIDO
    // -----------------------------------
    private function procesar(Request $request, $viewConfirmacion, $carritoRoute)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email',
            'direccion' => 'required|string|max:255',
        ]);

        $carrito = session()->get('carrito', []);
        if (empty($carrito)) {
            return redirect()->route($carritoRoute)->with('error', 'Tu carrito está vacío.');
        }

        $total = array_sum(array_column($carrito, 'subtotal'));

        $compra = Compra::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'estado' => 'Completada',
            'direccion' => $request->direccion,
        ]);

        foreach ($carrito as $producto) {
            CompraDetalle::create([
                'compra_id' => $compra->id,
                'producto_id' => $producto['id'],
                'cantidad' => $producto['cantidad'],
                'precio' => $producto['precio'],
                'subtotal' => $producto['subtotal'],
            ]);
        }

        session()->forget('carrito');

        $pedido = [
            'cliente' => $request->only('nombre', 'email', 'direccion'),
            'productos' => $carrito,
            'total' => $total,
        ];

        return view($viewConfirmacion, compact('pedido', 'compra'));
    }

    // -----------------------------------
    // GENERAR FACTURA PDF
    // -----------------------------------
    public function generarFactura($id)
    {
        $compra = Compra::with(['detalles.producto', 'usuario'])->findOrFail($id);

        $subtotal = $compra->total / 1.19;
        $iva = $compra->total - $subtotal;

        $logo = base64_encode(file_get_contents(public_path('images/logo.png')));

        $data = [
            'empresa' => 'Eterna Joyería',
            'direccion' => $compra->direccion,
            'cliente' => $compra->usuario->name ?? 'Cliente',
            'email' => $compra->usuario->email ?? '',
            'fecha' => now()->format('d/m/Y'),
            'hora' => now()->format('H:i'),
            'logo' => $logo,
            'productos' => $compra->detalles->map(function ($d) {
                return (object)[
                    'name' => $d->producto->nombre,
                    'quantity' => $d->cantidad,
                    'total' => $d->subtotal,
                ];
            }),
            'subtotal' => number_format($subtotal, 2),
            'iva' => number_format($iva, 2),
            'total' => number_format($compra->total, 2),
        ];

        $pdf = Pdf::loadView('factura.factura', $data);
        return $pdf->download("Factura_{$compra->id}.pdf");
    }
}
