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



// Página principal
Route::get('/', [JoyeriaController::class, 'index'])->name('home');

// Autenticación
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ==========================
// SECCIÓN DE TIENDA (CLIENTES)
// ==========================
Route::get('/productos', [TiendaController::class, 'index'])->name('tienda.productos');
Route::get('/producto/{id}', [TiendaController::class, 'show'])->name('tienda.producto');

// ==========================
// CARRITO
// ==========================
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::get('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::get('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::get('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

// ==========================
// CHECKOUT
// ==========================
Route::get('/checkout', [CheckoutController::class, 'mostrarFormulario'])->name('checkout.form');
Route::post('/checkout', [CheckoutController::class, 'procesarPedido'])->name('checkout.procesar');

// ==========================
// COMPRAS DEL USUARIO
// ==========================
Route::get('/miscompras', [CompraController::class, 'index'])->name('compras.index');

// ==========================
// ADMINISTRACIÓN (con autenticación)
// ==========================
Route::prefix('admin')->middleware('auth')->group(function () {

    // CRUD de proveedores
    Route::resource('proveedores', ProveedoreController::class);

    // CRUD de productos (catálogo interno del admin)
    Route::resource('catalogo', ProductoController::class);

    // CRUD de inventarios
    Route::resource('inventarios', InventarioController::class);

    // CRUD de banners
    Route::resource('banners', BannerController::class);

    // CRUD de piezas destacadas
    Route::resource('pieza-destacadas', PiezaDestacadaController::class);

    // Sobre Nosotros (solo un registro, editar)
    Route::get('sobre-nosotros', [SobreNosotrosController::class, 'edit'])->name('sobre.edit');
    Route::post('sobre-nosotros', [SobreNosotrosController::class, 'update'])->name('sobre.update');
});


