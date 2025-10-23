@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('template_title')
    {{ $producto->nombre ?? __('Mostrar Producto') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Detalles del Producto') }}</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('catalogo.index') }}"> {{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        <div class="form-group mb-2 mb20">
                            <strong>Nombre:</strong>
                            {{ $producto->nombre }}
                        </div>

                        <div class="form-group mb-2 mb20">
                            <strong>Descripción:</strong>
                            {{ $producto->descripcion }}
                        </div>

                        <div class="form-group mb-2 mb20">
                            <strong>Precio:</strong>
                            ${{ number_format($producto->precio, 2) }}
                        </div>

                        <div class="form-group mb-2 mb20">
                            <strong>Proveedor:</strong>
                            {{ $producto->proveedor->nombre ?? 'Sin proveedor' }}
                        </div>

                        <div class="form-group mb-2 mb20">
                            <strong>Imagen:</strong><br>
                            @if ($producto->imagen)
                                <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" width="200" class="mt-2 rounded">
                            @else
                                <span class="text-muted">No hay imagen disponible</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
