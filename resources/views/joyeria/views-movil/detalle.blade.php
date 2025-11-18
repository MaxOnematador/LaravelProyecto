@extends('layouts.app')

@section('template_title')
    Detalle del Producto - Móvil
@endsection

@section('content')
<!-- jQuery y jQuery Mobile -->
<link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" />
<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
<script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
<link rel="stylesheet" href="{{ asset('css/cssMovil.css') }}">

<style>
    .ui-card img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .ui-card {
        padding: 10px;
        margin-bottom: 15px;
        background: #fff;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        border-radius: 8px;
    }

    h2, h3, h4 {
        text-align: center;
        margin-bottom: 5px;
    }

    p {
        font-size: 0.95rem;
        margin-bottom: 8px;
        text-align: center;
    }

    .btn-volver {
        display: block;
        width: 80%;
        margin: 10px auto;
    }
</style>

<div data-role="page" id="detalle-producto">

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
        <h1>{{ $producto->nombre }}</h1>
    </div>

    <!-- Contenido principal -->
    <div role="main" class="ui-content text-center">

        <div class="ui-card ui-shadow-inset ui-corner-all">
            <div class="ui-body ui-body-a">
                @if($producto->imagen)
                    <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}">
                @else
                    <img src="{{ asset('images/no-image.jpg') }}" alt="Sin imagen">
                @endif

                <h2>{{ $producto->nombre }}</h2>
                <p><strong>Precio:</strong> ${{ number_format($producto->precio,2) }}</p>
                <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>

                <a href="{{ route('tienda.productos.movil') }}" class="ui-btn ui-btn-b ui-corner-all btn-volver">
                    Volver
                </a>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div data-role="footer" data-position="fixed">
        <h4>Producto Móvil</h4>
    </div>

</div>
@endsection
