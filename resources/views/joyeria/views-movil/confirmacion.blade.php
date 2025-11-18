@extends('layouts.app')

@section('template_title')
    Pedido Confirmado - Móvil
@endsection

@section('content')
<!-- jQuery y jQuery Mobile -->
<link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" />
<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
<script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
<link rel="stylesheet" href="{{ asset('css/cssMovil.css') }}">

<div data-role="page" id="confirmacion-pedido">

    <!-- Menú lateral móvil -->
    <div data-role="panel" id="menu" data-display="overlay" data-theme="b">
        <h3>Menú</h3>
        <ul data-role="listview" data-inset="true">
            <li><a href="{{ route('home.movil') }}"><span class="ui-icon ui-icon-home ui-btn-icon-left"></span>Inicio</a></li>
            <li data-role="list-divider">Productos</li>
            <li><a href="{{ route('tienda.productos.movil') }}"><span class="ui-icon ui-icon-shop ui-btn-icon-left"></span>Ver Todos</a></li>
            <li data-role="list-divider">Carrito</li>
            <li><a href="{{ route('carrito.index.movil') }}"><span class="ui-icon ui-icon-basket ui-btn-icon-left"></span>Mi Carrito</a></li>
            <li data-role="list-divider">Mi Cuenta</li>
            <li><a href="{{ route('compras.index.movil') }}"><span class="ui-icon ui-icon-user ui-btn-icon-left"></span>Mis Compras</a></li>
            <li data-role="list-divider">Extras</li>
            <li><a href="{{ url('/') }}" data-ajax="false"><span class="ui-icon ui-icon-arrow-l ui-btn-icon-left"></span>Versión Escritorio</a></li>
        </ul>
    </div>

    <!-- Header -->
    <div data-role="header" data-position="fixed">
        <a href="#menu" class="ui-btn ui-icon-bars ui-btn-icon-notext"></a>
        <h1>Pedido Confirmado</h1>
    </div>

    <!-- Contenido principal -->
    <div role="main" class="ui-content text-center">

        <h1 class="text-success">¡Pedido confirmado!</h1>
        <p class="lead">
            Gracias <strong>{{ $pedido['cliente']['nombre'] }}</strong> por tu compra.<br>
            Hemos enviado la confirmación a <strong>{{ $pedido['cliente']['email'] }}</strong>.
        </p>

        <div class="ui-card ui-shadow-inset ui-corner-all mb-3" style="max-width: 600px; margin:auto;">
            <div class="ui-body ui-body-a">
                <h4>Detalles del pedido</h4>
                <ul data-role="listview" data-inset="true">
                    @foreach ($pedido['productos'] as $item)
                        <li>
                            {{ $item['nombre'] }} (x{{ $item['cantidad'] }})
                            <span class="ui-li-count">${{ number_format($item['subtotal'],2) }}</span>
                        </li>
                    @endforeach
                    <li>
                        <strong>Total</strong>
                        <span class="ui-li-count">${{ number_format($pedido['total'],2) }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <a href="{{ route('tienda.productos.movil') }}" class="ui-btn ui-btn-a ui-corner-all mb-2">Seguir comprando</a>

        <!-- Botón generar factura -->
        @if(!empty($compra->id))
            <a href="{{ route('pedido.factura', $compra->id) }}" class="ui-btn ui-btn-b ui-corner-all mt-2" target="_blank">
                Generar Factura PDF
            </a>
        @endif

    </div>

    <!-- Footer -->
    <div data-role="footer" data-position="fixed">
        <h4>Confirmación Móvil</h4>
    </div>

</div>
@endsection
