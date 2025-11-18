<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedoreController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\JoyeriaController; 
use App\Http\Controllers\PiezaDestacadaController; 
use App\Http\Controllers\SobreNosotrosController; 

// ==========================
// RUTAS PÚBLICAS ESCRITORIO
// ==========================
Route::get('/', [JoyeriaController::class, 'index'])->name('home');
Route::get('/productos', [TiendaController::class, 'index'])->name('tienda.productos');
Route::get('/producto/{id}', [TiendaController::class, 'show'])->name('tienda.producto');
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::get('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::get('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::get('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
Route::get('/checkout', [CheckoutController::class, 'mostrarFormulario'])->name('checkout.form');
Route::post('/checkout', [CheckoutController::class, 'procesarPedido'])->name('checkout.procesar');
// Factura en PDF
Route::get('/factura/{id}', [CheckoutController::class, 'generarFactura'])
    ->name('pedido.factura')
    ->middleware('auth');
Route::get('/miscompras', [CompraController::class, 'index'])->name('compras.index');

// ==========================
// AUTENTICACIÓN
// ==========================
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ==========================
// ADMINISTRACIÓN (auth)
// ==========================
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('proveedores', ProveedoreController::class);
    Route::resource('catalogo', ProductoController::class);
    Route::resource('inventarios', InventarioController::class);
    Route::resource('banners', BannerController::class);
    Route::resource('pieza-destacadas', PiezaDestacadaController::class);

    Route::get('sobre-nosotros', [SobreNosotrosController::class, 'edit'])->name('sobre.edit');
    Route::post('sobre-nosotros', [SobreNosotrosController::class, 'update'])->name('sobre.update');
});

// ==========================
// RUTAS MÓVILES (públicas)
// ==========================
Route::prefix('movil')->middleware('auth')->group(function () {
    Route::get('/', [JoyeriaController::class, 'indexMovil'])->name('home.movil');
    Route::get('/productos', [TiendaController::class, 'indexMovil'])->name('tienda.productos.movil');
    Route::get('/producto/{id}', [TiendaController::class, 'showMovil'])->name('tienda.producto.movil');
    Route::get('/carrito', [CarritoController::class, 'indexMovil'])->name('carrito.index.movil');
    Route::get('/carrito/agregar/{id}', [CarritoController::class, 'agregarMovil'])->name('carrito.agregar.movil');
    Route::get('/carrito/eliminar/{id}', [CarritoController::class, 'eliminarMovil'])->name('carrito.eliminar.movil');
    Route::get('/carrito/vaciar', [CarritoController::class, 'vaciarMovil'])->name('carrito.vaciar.movil');
    Route::get('/checkout', [CheckoutController::class, 'mostrarFormularioMovil'])->name('checkout.form.movil');
    Route::post('/checkout', [CheckoutController::class, 'procesarPedidoMovil'])->name('checkout.procesar.movil');
    Route::get('/miscompras', [CompraController::class, 'indexMovil'])->name('compras.index.movil');
});

