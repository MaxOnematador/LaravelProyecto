@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Piezas Destacadas</h1>

    <a href="{{ route('pieza-destacadas.create') }}" class="btn btn-primary mb-3">Agregar Nueva Pieza</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Imagen</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($piezas as $pieza)
                <tr>
                    <td>{{ $pieza->id }}</td>
                    <td>{{ $pieza->titulo }}</td>
                    <td>
                        @if($pieza->imagen)
                            <img src="{{ asset('storage/' . $pieza->imagen) }}" alt="{{ $pieza->titulo }}" width="100">
                        @endif
                    </td>
                    <td>{{ $pieza->precio ?? '-' }}</td>
                    <td>
                        <a href="{{ route('pieza-destacadas.edit', $pieza->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('pieza-destacadas.destroy', $pieza->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta pieza?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
