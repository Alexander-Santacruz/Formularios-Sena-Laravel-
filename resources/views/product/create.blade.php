
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Formulario producto</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripcion</label>
            <input type="text" name="descripcion" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" name="precio" class="form-control" step="0.01">
        </div>

        <div class="mb-3">
            <label class="form-label">Cantidad</label>
            <input type="number" name="cantidad" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Peso</label>
            <input type="number" name="peso" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tamaño</label>
            <input type="number" name="tamano" class="form-control">
        </div>

        <div class="mb-3">
            <label for="user_id" class="form-label">Usuario</label>
            <select name="user_id" id="user_id" class="form-control">
                <option value="">Seleccione un usuario</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Ingresar Producto</button>
        <a href="{{ route('product.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
