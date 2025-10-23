@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Banners</h1>
    <a href="{{ route('banners.create') }}" class="btn btn-primary mb-3">Nuevo Banner</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Título</th>
                <th>Imagen</th>
                <th>Link</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($banners as $banner)
                <tr>
                    <td>{{ $banner->titulo }}</td>
                    <td><img src="{{ asset('storage/' . $banner->imagen) }}" alt="" width="100"></td>
                    <td>{{ $banner->link }}</td>
                    <td>
                        <a href="{{ route('banners.edit', $banner) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('banners.destroy', $banner) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar banner?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
