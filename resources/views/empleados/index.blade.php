@extends('layouts.panel')

@section('page_title', 'Empleados')
@section('page_heading', 'Gestión de empleados')

@section('page_content')
@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-body">
        <h2 class="h6 mb-0 fw-semibold">Registrar nuevo empleado</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('empleados.store') }}" class="row g-3">
            @csrf
            <div class="col-12 col-md-3">
                <label for="name" class="form-label">Nombre completo</label>
                <input type="text"
                       id="name"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-3">
                <label for="role" class="form-label">Rol</label>
                <select id="role"
                        name="role"
                        class="form-select @error('role') is-invalid @enderror"
                        required>
                    <option value="">Selecciona un rol</option>
                    <option value="administrador" @selected(old('role') === 'administrador')>Administrador</option>
                    <option value="recepcionista" @selected(old('role') === 'recepcionista')>Recepcionista</option>
                    <option value="limpieza" @selected(old('role') === 'limpieza')>Limpieza</option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 text-end">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-person-plus"></i> Guardar empleado
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-body">
        <form method="GET" action="{{ route('empleados.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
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

            <div class="col-12 col-md-3">
                <label for="filtro_role" class="visually-hidden">Filtrar por rol</label>
                <select id="filtro_role" name="role" class="form-select">
                    <option value="">Todos los roles</option>
                    <option value="administrador" @selected($role === 'administrador')>Administrador</option>
                    <option value="recepcionista" @selected($role === 'recepcionista')>Recepcionista</option>
                    <option value="limpieza" @selected($role === 'limpieza')>Limpieza</option>
                </select>
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i> Filtrar
                </button>
                <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary">Limpiar</a>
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
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Alta</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empleados as $empleado)
                        <tr>
                            <td>{{ $empleados->firstItem() + $loop->index }}</td>
                            <td>{{ $empleado->name }}</td>
                            <td>{{ $empleado->email }}</td>
                            <td>
                                <span class="badge text-bg-secondary text-uppercase">{{ $empleado->role }}</span>
                            </td>
                            <td>{{ $empleado->created_at?->format('d/m/Y') }}</td>
                            <td class="text-end">
                                @if($empleado->id !== auth()->id())
                                    <form method="POST"
                                          action="{{ route('empleados.destroy', $empleado) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Eliminar a este empleado?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">Sesión actual</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No se encontraron empleados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-body">
        {{ $empleados->links() }}
    </div>
</div>
@stop