@extends('layouts.app')

@section('template_title')
    Mis Compras - Móvil
@endsection

@section('content')
<!-- jQuery y jQuery Mobile -->
<link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" />
<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
<script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
<link rel="stylesheet" href="{{ asset('css/cssMovil.css') }}">

<div data-role="page" id="mis-compras">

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
        <h1>Mis Compras</h1>
    </div>

    <!-- Contenido principal -->
    <div role="main" class="ui-content">

        @if($compras->isEmpty())
            <p class="text-center ui-corner-all ui-body ui-body-b">Aún no has realizado ninguna compra.</p>
        @else
            @foreach($compras as $compra)
                <div class="ui-card ui-shadow-inset ui-corner-all mb-3">
                    <div class="ui-body ui-body-a">
                        <h4>Compra #{{ $compra->id }}</h4>
                        <p>Fecha: {{ $compra->created_at->format('d/m/Y') }}</p>
                        <p>Total: <strong>${{ number_format($compra->total, 2) }}</strong></p>
                        <a href="#" class="ui-btn ui-btn-b ui-corner-all ui-mini">Ver detalles</a>
                    </div>
                </div>
            @endforeach
        @endif

    </div>

    <!-- Footer -->
    <div data-role="footer" data-position="fixed">
        <h4>Mis Compras</h4>
    </div>

</div>
@endsection
