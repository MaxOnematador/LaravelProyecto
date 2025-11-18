@extends('layouts.app')

@section('template_title')
    Joyería - Móvil
@endsection

@section('content')
    <!-- jQuery y jQuery Mobile -->
    <link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css" />
    <script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
    <script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/cssMovil.css') }}">

    <style>
        /* Ajustes responsivos para móvil */
        .banner img,
        .pieza img,
        .gallery img,
        .sobre img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .banner, .pieza, .sobre {
            padding: 10px;
            margin-bottom: 15px;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        .gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            justify-content: space-between;
        }

        .gallery img {
            width: calc(50% - 5px);
            margin-bottom: 5px;
        }

        h2, h3, h4 {
            font-weight: 600;
        }

        p {
            font-size: 0.9rem;
        }
    </style>

    <div data-role="page" id="joyeria">

        <!-- Menú lateral móvil -->
        <div data-role="panel" id="menu" data-display="overlay" data-theme="b">
            <h3>Menú</h3>

            @auth
                <p style="padding: 10px; font-weight: bold;">
                    Hola, {{ auth()->user()->name }}
                </p>
            @endauth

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

                @auth
                    <li data-role="list-divider">Sesión</li>
                    <li>
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span class="ui-icon ui-icon-power ui-btn-icon-left"></span>
                            Cerrar sesión
                        </a>
                    </li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @endauth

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
            <h1>Joyería Móvil</h1>
            @auth
                <small style="display:block; font-size:0.8rem;">Hola, {{ auth()->user()->name }}</small>
            @endauth
        </div>

        <!-- Contenido principal -->
        <div role="main" class="ui-content">

            @foreach($banners as $banner)
                <div class="banner">
                    <h2>{{ $banner->titulo }}</h2>
                    <p>Descubre la elegancia y el brillo de nuestras piezas únicas.</p>
                    @if($banner->link)
                        <a href="{{ $banner->link }}" class="ui-btn ui-btn-b ui-corner-all">Ver más</a>
                    @endif
                    <img src="{{ asset('storage/' . $banner->imagen) }}" alt="{{ $banner->titulo }}">
                </div>
            @endforeach

            <h3>Piezas Destacadas</h3>
            @foreach($piezas as $pieza)
                <div class="pieza">
                    <h4>{{ $pieza->titulo }}</h4>
                    @if($pieza->descripcion)
                        <p>{{ $pieza->descripcion }}</p>
                    @endif
                    @if($pieza->precio)
                        <p>Precio: ${{ number_format($pieza->precio,2) }}</p>
                    @endif
                    <img src="{{ asset('storage/' . $pieza->imagen) }}" alt="{{ $pieza->titulo }}">
                </div>
            @endforeach

            <h3>Sobre Nosotros</h3>
            <div class="sobre">
                <p>{{ $sobre->descripcion ?? 'Somos una joyería familiar con tradición y pasión por las piezas únicas.' }}</p>
                <img src="{{ !empty($sobre?->imagen) ? asset('storage/' . $sobre->imagen) : asset('images/default-sobre.jpg') }}"
                    alt="Sobre Nosotros">
            </div>

            <h3>Galería</h3>
            <div class="gallery">
                @foreach([
                    "https://sublimetentacion.com/wp-content/uploads/2025/01/PRIMERLANZAMIENTOAGOSTO-21-600x600.jpg",
                    "https://sublimetentacion.com/wp-content/uploads/2025/01/SUBLIME-24DEMAYOSEGUNDOLANZAMIENTO-079-600x600.jpg",
                    "https://sublimetentacion.com/wp-content/uploads/2025/06/IMG_6785-600x600.jpeg",
                    "https://sublimetentacion.com/wp-content/uploads/2025/08/IMG_9196-600x600.jpeg"
                ] as $img)
                    <img src="{{ $img }}" alt="Joya" class="ui-shadow-inset ui-corner-all">
                @endforeach
            </div>

        </div>

        <!-- Footer -->
        <div data-role="footer" data-position="fixed">
            <h4>Catálogo Móvil</h4>
        </div>

    </div>
@endsection
