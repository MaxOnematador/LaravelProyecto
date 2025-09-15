@extends('layouts.app')

@section('template_title')
    Joyería - Página Principal
@endsection

@section('content')
    <div class="container-fluid p-0">
        <!-- Hero Section -->
        <section class="hero bg-dark text-white py-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 text-center text-lg-start">
                        <h1 class="display-4 fw-bold">Bienvenido a Nuestra Joyería</h1>
                        <p class="lead">Descubre la elegancia y el brillo de nuestras piezas únicas...</p>
                    </div>
                    <div class="col-lg-6 text-center">
                        <img src="{{ asset('images/logo.jpg') }}" alt="LogoJoyería" class="img-fluid rounded ms-2"
                            style="max-width: 200px;">
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Jewelry Section -->
        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-4">Piezas Destacadas</h2>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/300x200/ffd700/000000?text=Anillo+de+Oro"
                                class="card-img-top" alt="Anillo de Oro">
                            <div class="card-body">
                                <h5 class="card-title">Anillo de Oro</h5>
                                <p class="card-text">Elegante anillo de oro de 18 quilates, perfecto para ocasiones
                                    especiales.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/300x200/c0c0c0/000000?text=Collar+de+Plata"
                                class="card-img-top" alt="Collar de Plata">
                            <div class="card-body">
                                <h5 class="card-title">Collar de Plata</h5>
                                <p class="card-text">Delicado collar de plata esterlina con diseño moderno y sofisticado.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/300x200/000000/ffffff?text=Pulsera+de+Diamantes"
                                class="card-img-top" alt="Pulsera de Diamantes">
                            <div class="card-body">
                                <h5 class="card-title">Pulsera de Diamantes</h5>
                                <p class="card-text">Exquisita pulsera adornada con diamantes de alta calidad.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="bg-light py-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h2>Sobre Nuestra Joyería</h2>
                        <p>Somos una joyería familiar con más de 50 años de experiencia en el arte de la orfebrería. Nos
                            dedicamos a crear piezas únicas que reflejan la belleza y la elegancia atemporal.</p>
                        <p>Nuestro compromiso es con la calidad, la artesanía y la satisfacción de nuestros clientes. Cada
                            pieza es elaborada con los mejores materiales y técnicas tradicionales.</p>
                    </div>
                    <div class="col-lg-6">
                        <img src="https://via.placeholder.com/500x300/8b4513/ffffff?text=Taller+de+Joyeria"
                            alt="Taller de Joyería" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-4">Galería</h2>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <img src="https://via.placeholder.com/250x250/ffd700/000000?text=Joyas+1" alt="Joya 1"
                            class="img-fluid rounded">
                    </div>
                    <div class="col-md-3 mb-3">
                        <img src="https://via.placeholder.com/250x250/c0c0c0/000000?text=Joyas+2" alt="Joya 2"
                            class="img-fluid rounded">
                    </div>
                    <div class="col-md-3 mb-3">
                        <img src="https://via.placeholder.com/250x250/000000/ffffff?text=Joyas+3" alt="Joya 3"
                            class="img-fluid rounded">
                    </div>
                    <div class="col-md-3 mb-3">
                        <img src="https://via.placeholder.com/250x250/8b4513/ffffff?text=Joyas+4" alt="Joya 4"
                            class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection