@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Sobre Nosotros</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('sobre.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $sobre->titulo ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="5">{{ old('descripcion', $sobre->descripcion ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="imagen" class="form-label">Imagen</label>
            @if(!empty($sobre->imagen))
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $sobre->imagen) }}" alt="Sobre Nosotros" width="200">
                </div>
            @endif
            <input type="file" name="imagen" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
@endsection
