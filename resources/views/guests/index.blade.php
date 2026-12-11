@extends('layouts.panel')

@section('page_title', 'Huéspedes')
@section('page_heading', 'Directorio de huéspedes')

@section('page_content')
@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm" role="alert">
        <strong>Revisa los datos del formulario:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-body">
        <h2 class="h6 mb-0 fw-semibold">Registrar nuevo huésped</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('guests.store') }}" class="row g-3">
            @csrf

            <div class="col-12 col-md-4">
                <label for="full_name" class="form-label">Nombre completo</label>
                <input type="text"
                       id="full_name"
                       name="full_name"
                       class="form-control"
                       value="{{ old('full_name') }}"
                       required>
            </div>

            <div class="col-6 col-md-2">
                <label for="document_type" class="form-label">Tipo Doc.</label>
                <select id="document_type" name="document_type" class="form-select" required>
                    <option value="DNI" @selected(old('document_type', 'DNI') === 'DNI')>DNI</option>
                    <option value="RUC" @selected(old('document_type') === 'RUC')>RUC</option>
                    <option value="PASAPORTE" @selected(old('document_type') === 'PASAPORTE')>Pasaporte</option>
                    <option value="CE" @selected(old('document_type') === 'CE')>Carnet Ext.</option>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label for="document_number" class="form-label">N° Documento</label>
                <input type="text"
                       id="document_number"
                       name="document_number"
                       class="form-control"
                       value="{{ old('document_number') }}"
                       required>
            </div>

            <div class="col-6 col-md-3">
                <label for="phone" class="form-label">Teléfono / Celular</label>
                <input type="text"
                       id="phone"
                       name="phone"
                       class="form-control"
                       value="{{ old('phone') }}">
            </div>

            <div class="col-6 col-md-4">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}">
            </div>

            <div class="col-12 col-md-8">
                <label for="notes" class="form-label">Notas / Preferencias</label>
                <input type="text"
                       id="notes"
                       name="notes"
                       class="form-control"
                       value="{{ old('notes') }}"
                       placeholder="Ej. Piso bajo, factura con RUC, alergias">
            </div>

            <div class="col-12 text-end">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-person-plus"></i> Guardar huésped
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-body">
        <form method="GET" action="{{ route('guests.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <label for="buscar" class="visually-hidden">Buscar huésped</label>
                <input type="search"
                       id="buscar"
                       name="buscar"
                       class="form-control"
                       value="{{ $buscar }}"
                       placeholder="Buscar por nombre, documento o teléfono">
            </div>

            <div class="col-6 col-md-3">
                <label for="document_type_filter" class="visually-hidden">Tipo de documento</label>
                <select id="document_type_filter" name="document_type" class="form-select">
                    <option value="">Todos los documentos</option>
                    <option value="DNI" @selected($documentType === 'DNI')>DNI</option>
                    <option value="RUC" @selected($documentType === 'RUC')>RUC</option>
                    <option value="PASAPORTE" @selected($documentType === 'PASAPORTE')>Pasaporte</option>
                    <option value="CE" @selected($documentType === 'CE')>Carnet Ext.</option>
                </select>
            </div>

            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="{{ route('guests.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Huésped</th>
                        <th>Documento</th>
                        <th>Teléfono</th>
                        <th>Reservas</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($guests as $guest)
                        <tr>
                            <td>{{ $guests->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold">{{ $guest->full_name }}</div>
                                @if($guest->email)
                                    <div class="text-muted small">{{ $guest->email }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge text-bg-secondary">{{ $guest->document_type }}</span>
                                {{ $guest->document_number }}
                            </td>
                            <td>{{ $guest->phone ?? '—' }}</td>
                            <td>
                                <span class="badge text-bg-info">{{ $guest->reservations_count }}</span>
                            </td>
                            <td class="text-end">
                                <form method="POST"
                                      action="{{ route('guests.destroy', $guest) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Eliminar este huésped?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No hay huéspedes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-body">
        {{ $guests->links() }}
    </div>
</div>
@stop