@extends('layouts.app')

@section('template_title')
    Checkout - Móvil
@endsection

@section('content')
<!-- jQuery y jQuery Mobile -->
<link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" />
<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
<script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
<link rel="stylesheet" href="{{ asset('css/cssMovil.css') }}">

<style>
    form label {
        font-weight: bold;
        margin-top: 10px;
    }

    form input, form textarea {
        width: 100%;
        margin-bottom: 10px;
    }

    .ui-card {
        margin-bottom: 15px;
    }
</style>

<div data-role="page" id="checkout">

    <!-- Menú lateral móvil -->
    <div data-role="panel" id="menu" data-display="overlay" data-theme="b">
        <h3>Menú</h3>
        <ul data-role="listview" data-inset="true">

            <!-- Inicio -->
            <li>
                <a href="{{ route('home.movil') }}">
                    <span class="ui-icon ui-icon-home ui-btn-icon-left"></span>
                    Inicio
                </a>
            </li>

            <!-- Productos -->
            <li data-role="list-divider">Productos</li>
            <li>
                <a href="{{ route('tienda.productos.movil') }}">
                    <span class="ui-icon ui-icon-shop ui-btn-icon-left"></span>
                    Ver Todos
                </a>
            </li>

            <!-- Carrito -->
            <li data-role="list-divider">Carrito</li>
            <li>
                <a href="{{ route('carrito.index.movil') }}">
                    <span class="ui-icon ui-icon-basket ui-btn-icon-left"></span>
                    Mi Carrito
                </a>
            </li>

            <!-- Mis compras -->
            <li data-role="list-divider">Mi Cuenta</li>
            <li>
                <a href="{{ route('compras.index.movil') }}">
                    <span class="ui-icon ui-icon-user ui-btn-icon-left"></span>
                    Mis Compras
                </a>
            </li>

            <!-- Versión Escritorio -->
            <li data-role="list-divider">Extras</li>
            <li>
                <a href="{{ url('/') }}" data-ajax="false">
                    <span class="ui-icon ui-icon-arrow-l ui-btn-icon-left"></span>
                    Versión Escritorio
                </a>
            </li>

        </ul>
    </div>

    <!-- Header -->
    <div data-role="header" data-position="fixed">
        <a href="#menu" class="ui-btn ui-icon-bars ui-btn-icon-notext"></a>
        <h1>Procesar Pago</h1>
    </div>

    <!-- Contenido principal -->
    <div role="main" class="ui-content">

        <form action="{{ route('checkout.procesar.movil') }}" method="POST" class="ui-body ui-body-a ui-corner-all">
            @csrf

            <h4>Datos del Cliente</h4>

            <label for="nombre">Nombre completo</label>
            <input type="text" name="nombre" value="" required>

            <label for="email">Correo electrónico</label>
            <input type="email" name="email" value="" required>

            <label for="direccion">Dirección de envío</label>
            <textarea name="direccion" rows="3" required></textarea>

            <h4 class="mt-3">Resumen del pedido</h4>
            <ul data-role="listview" data-inset="true" class="mb-3">
                @foreach ($carrito as $item)
                    <li>
                        {{ $item['nombre'] }} (x{{ $item['cantidad'] }})
                        <span class="ui-li-count">${{ number_format($item['subtotal'],2) }}</span>
                    </li>
                @endforeach
                <li>
                    <strong>Total</strong>
                    <span class="ui-li-count">${{ number_format($total,2) }}</span>
                </li>
            </ul>

            <a href="{{ route('carrito.index.movil') }}" class="ui-btn ui-btn-b ui-corner-all mb-2">Volver al carrito</a>
            <button type="submit" class="ui-btn ui-btn-a ui-corner-all">Confirmar pedido</button>
        </form>

    </div>

    <!-- Footer -->
    <div data-role="footer" data-position="fixed">
        <h4>Checkout Móvil</h4>
    </div>

</div>
@endsection
