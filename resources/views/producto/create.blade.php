@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('template_title')
    {{ __('Crear') }} Producto
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Crear') }} Producto</span>
                    </div>

                    <div class="card-body bg-white">
                        {{-- Formulario con soporte para subida de imágenes --}}
                        <form method="POST" action="{{ route('catalogo.store') }}" role="form"
                            enctype="multipart/form-data">
                            @csrf

                            @include('producto.form')

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection