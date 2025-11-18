@extends('layouts.app')

@section('template_title')
    Carrito - Móvil
@endsection

@section('content')
<!-- jQuery y jQuery Mobile -->
<link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" />
<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
<script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
<link rel="stylesheet" href="{{ asset('css/cssMovil.css') }}">

<style>
    /* Ajustes para carrito */
    .ui-card img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 5px;
    }

    .ui-card {
        padding: 10px;
        margin-bottom: 15px;
        background: #fff;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        border-radius: 8px;
    }

    h4 {
        font-weight: 600;
        margin-bottom: 5px;
        text-align: center;
    }

    p {
        font-size: 0.9rem;
        margin-bottom: 5px;
        text-align: center;
    }

    .total-container {
        padding: 10px;
        margin-top: 15px;
        background: #f7f7f7;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        text-align: center;
    }

    .total-container h4 {
        margin-bottom: 10px;
    }
</style>

<div data-role="page" id="carrito">

    <!-- Panel lateral móvil -->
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

            <!-- Checkout -->
            <li data-role="list-divider">Checkout</li>
            <li>
                <a href="{{ route('checkout.form.movil') }}">
                    <span class="ui-icon ui-icon-check ui-btn-icon-left"></span>
                    Finalizar Compra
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

            <!-- Opcional: enlace a escritorio -->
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
        <h1>Tu Carrito</h1>
    </div>

    <!-- Contenido principal -->
    <div role="main" class="ui-content">

        @if (session('success'))
            <div class="ui-body ui-body-b ui-corner-all text-center mb-3">{{ session('success') }}</div>
        @endif

        @if (count($carrito) > 0)
            @foreach ($carrito as $item)
                <div class="ui-card ui-shadow-inset ui-corner-all">
                    <div class="ui-body ui-body-a text-center">
                        @if($item['imagen'])
                            <img src="{{ asset('storage/' . $item['imagen']) }}" alt="{{ $item['nombre'] }}">
                        @else
                            <img src="{{ asset('images/no-image.jpg') }}" alt="Sin imagen">
                        @endif

                        <h4>{{ $item['nombre'] }}</h4>
                        <p>Precio: ${{ number_format($item['precio'],2) }}</p>
                        <p>Cantidad: {{ $item['cantidad'] }}</p>
                        <p>Subtotal: ${{ number_format($item['subtotal'],2) }}</p>

                        <a href="{{ route('carrito.eliminar.movil', $item['id']) }}" class="ui-btn ui-btn-b ui-corner-all ui-mini mb-1">Eliminar</a>
                    </div>
                </div>
            @endforeach

            <div class="total-container">
                <h4>Total: <strong>${{ number_format($total,2) }}</strong></h4>
                <a href="{{ route('carrito.vaciar.movil') }}" class="ui-btn ui-btn-b ui-corner-all ui-mini mb-1">Vaciar carrito</a>
                <a href="{{ route('checkout.form.movil') }}" class="ui-btn ui-btn-a ui-corner-all ui-mini">Proceder al pago</a>
            </div>

        @else
            <p class="text-center ui-body ui-body-b ui-corner-all">Tu carrito está vacío.</p>
        @endif

    </div>

    <!-- Footer -->
    <div data-role="footer" data-position="fixed">
        <h4>Carrito Móvil</h4>
    </div>

</div>
@endsection
