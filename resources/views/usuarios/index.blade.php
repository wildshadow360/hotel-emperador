@extends('layouts.panel')

@section('page_title', 'Usuarios')
@section('page_heading', 'Consulta de usuarios')

@section('page_content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-body">
        <form method="GET" action="{{ route('usuarios.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-8">
                <label for="buscar" class="visually-hidden">Buscar por nombre o correo</label>
                <input type="search"
                       id="buscar"
                       name="buscar"
                       class="form-control @error('buscar') is-invalid @enderror"
                       maxlength="100"
                       value="{{ $buscar }}"
                       placeholder="Buscar por nombre o correo">
                @error('buscar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Correo electrónico</th>
                        <th>Fecha de registro</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuarios->firstItem() + $loop->index }}</td>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td>{{ $usuario->created_at?->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">No se encontraron usuarios.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-body">
        {{ $usuarios->links() }}
    </div>
</div>
@stop