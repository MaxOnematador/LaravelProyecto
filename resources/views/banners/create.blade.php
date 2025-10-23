@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ isset($banner) ? 'Editar Banner' : 'Nuevo Banner' }}</h1>

    <form action="{{ isset($banner) ? route('banners.update', $banner) : route('banners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($banner))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $banner->titulo ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Imagen</label>
            <input type="file" name="imagen" class="form-control">
            @if(isset($banner) && $banner->imagen)
                <img src="{{ asset('storage/' . $banner->imagen) }}" alt="" width="150" class="mt-2">
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Link (opcional)</label>
            <input type="url" name="link" class="form-control" value="{{ old('link', $banner->link ?? '') }}">
        </div>

        <button class="btn btn-success">{{ isset($banner) ? 'Actualizar' : 'Guardar' }}</button>
    </form>
</div>
@endsection
