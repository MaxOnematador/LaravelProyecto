@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Pieza Destacada</h1>

    <form action="{{ route('pieza-destacadas.update', $piezaDestacada->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $piezaDestacada->titulo) }}" required>
        </div>

        <div class="mb-3">
            <label for="imagen" class="form-label">Imagen</label>
            @if($piezaDestacada->imagen)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $piezaDestacada->imagen) }}" alt="{{ $piezaDestacada->titulo }}" width="150">
                </div>
            @endif
            <input type="file" name="imagen" class="form-control">
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control">{{ old('descripcion', $piezaDestacada->descripcion) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="{{ old('precio', $piezaDestacada->precio) }}">
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('pieza-destacadas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
