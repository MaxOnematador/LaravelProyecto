@extends('layouts.app')

@section('template_title')
    Joyería - Página Principal
@endsection

@section('content')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">

    <div class="container-fluid p-0">
        <!-- Hero Section -->
        <section class="py-5 text-white" style="background-color: var(--color-dark);">
            <div class="container">
                <div class="row align-items-center">
                    @foreach($banners as $banner)
                        <div class="col-lg-6 text-center text-lg-start mb-3">
                            <h1 class="display-3 fw-bold">{{ $banner->titulo }}</h1>
                            <p class="lead fs-4">Descubre la elegancia y el brillo de nuestras piezas únicas.</p>
                            @if($banner->link)
                                <a href="{{ $banner->link }}" class="btn btn-primary btn-lg mt-3">Ver más</a>
                            @endif
                        </div>
                        <div class="col-lg-6 text-center mb-3">
                            <img src="{{ asset('storage/' . $banner->imagen) }}" alt="{{ $banner->titulo }}"
                                class="img-fluid rounded shadow" style="max-width: 220px;">
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-4 display-5 fw-bold">Piezas Destacadas</h2>
                <div class="row g-4">

                    @foreach($piezas as $pieza)
                        <div class="col-md-4 d-flex">
                            <div class="card shadow text-white flex-fill h-100" style="background-color: var(--color-rose);">
                                <img src="{{ asset('storage/' . $pieza->imagen) }}" class="card-img-top fixed-img"
                                    alt="{{ $pieza->titulo }}">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $pieza->titulo }}</h5>
                                    @if($pieza->descripcion)
                                        <p class="card-text">{{ $pieza->descripcion }}</p>
                                    @endif
                                    @if($pieza->precio)
                                        <p class="card-text fw-bold">Precio: ${{ number_format($pieza->precio, 2) }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="sobre-nosotros" class="py-5" style="background-color: var(--color-beige); color: var(--color-dark);">
            <div class="container">
                <div class="row align-items-center g-4">

                    <div class="col-lg-6">
                        <h2>{{ $sobre->titulo ?? 'Sobre Nosotros' }}</h2>
                        <p>{{ $sobre->descripcion ?? 'Somos una joyería familiar con tradición y pasión por las piezas únicas.' }}
                        </p>
                    </div>

                    <div class="col-lg-6 text-center">
                        @if(!empty($sobre?->imagen))
                            <img src="{{ asset('storage/' . $sobre->imagen) }}" alt="{{ $sobre->titulo ?? 'Sobre Nosotros' }}"
                                class="img-fluid rounded shadow">
                        @else
                            <img src="{{ asset('images/default-sobre.jpg') }}" alt="Imagen sobre nosotros"
                                class="img-fluid rounded shadow">
                        @endif
                    </div>

                </div>
            </div>
        </section>




        <!-- Gallery Section -->
        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-4 display-5 fw-bold">Galería</h2>
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <img src="https://sublimetentacion.com/wp-content/uploads/2025/01/PRIMERLANZAMIENTOAGOSTO-21-600x600.jpg"
                            alt="Joya 1" class="img-fluid rounded shadow">
                    </div>
                    <div class="col-6 col-md-3">
                        <img src="https://sublimetentacion.com/wp-content/uploads/2025/01/SUBLIME-24DEMAYOSEGUNDOLANZAMIENTO-079-600x600.jpg"
                            alt="Joya 2" class="img-fluid rounded shadow">
                    </div>
                    <div class="col-6 col-md-3">
                        <img src="https://sublimetentacion.com/wp-content/uploads/2025/06/IMG_6785-600x600.jpeg"
                            alt="Joya 3" class="img-fluid rounded shadow">
                    </div>
                    <div class="col-6 col-md-3">
                        <img src="https://sublimetentacion.com/wp-content/uploads/2025/08/IMG_9196-600x600.jpeg"
                            alt="Joya 4" class="img-fluid rounded shadow">
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection