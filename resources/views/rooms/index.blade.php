@extends('layouts.panel')

@section('page_title', 'Habitaciones Disponible')
@section('page_heading', 'habitaciones disponible')

@section('page_content')
@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm" role="alert">
        <strong>Revisa los datos de la habitación:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Disponibles</div>
                <div class="h3 fw-bold text-success mb-0">{{ $conteos['disponible'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Ocupadas</div>
                <div class="h3 fw-bold text-danger mb-0">{{ $conteos['ocupada'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">En limpieza</div>
                <div class="h3 fw-bold text-warning mb-0">{{ $conteos['limpieza'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Mantenimiento</div>
                <div class="h3 fw-bold text-secondary mb-0">{{ $conteos['mantenimiento'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-body">
        <h2 class="h6 mb-0 fw-semibold">Agregar habitación</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('rooms.store') }}" class="row g-3">
            @csrf
            <div class="col-6 col-md-2">
                <label class="form-label">Número</label>
                <input type="text" name="number" class="form-control @error('number') is-invalid @enderror" value="{{ old('number') }}" placeholder="301" required>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label">Piso</label>
                <input type="number" name="floor" min="1" max="30" class="form-control" value="{{ old('floor', 1) }}" required>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Tipo</label>
                <select name="type" class="form-select" required>
                    <option value="Simple">Simple</option>
                    <option value="Doble">Doble</option>
                    <option value="Matrimonial">Matrimonial</option>
                    <option value="Suite Emperador">Suite Emperador</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label">Tarifa / Noche (S/)</label>
                <input type="number" step="0.01" min="0" name="price_per_night" class="form-control" value="{{ old('price_per_night', '100.00') }}" required>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label">Estado inicial</label>
                <select name="status" class="form-select" required>
                    <option value="disponible">Disponible</option>
                    <option value="limpieza">Limpieza</option>
                    <option value="mantenimiento">Mantenimiento</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Notas (opcional)</label>
                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="Ej. Vista a la plaza, cama queen">
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-plus-circle"></i> Registrar habitación
                </button>
            </div>
        </form>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('rooms.index') }}" class="btn btn-sm {{ $estado === '' ? 'btn-dark' : 'btn-outline-dark' }}">Todas ({{ $conteos['total'] }})</a>
    <a href="{{ route('rooms.index', ['status' => 'disponible']) }}" class="btn btn-sm {{ $estado === 'disponible' ? 'btn-success' : 'btn-outline-success' }}">Disponibles</a>
    <a href="{{ route('rooms.index', ['status' => 'ocupada']) }}" class="btn btn-sm {{ $estado === 'ocupada' ? 'btn-danger' : 'btn-outline-danger' }}">Ocupadas</a>
    <a href="{{ route('rooms.index', ['status' => 'limpieza']) }}" class="btn btn-sm {{ $estado === 'limpieza' ? 'btn-warning' : 'btn-outline-warning' }}">Limpieza</a>
    <a href="{{ route('rooms.index', ['status' => 'mantenimiento']) }}" class="btn btn-sm {{ $estado === 'mantenimiento' ? 'btn-secondary' : 'btn-outline-secondary' }}">Mantenimiento</a>
</div>

@php
    $roomsByFloor = $rooms->groupBy('floor')->sortKeys();
@endphp

@forelse($roomsByFloor as $floor => $floorRooms)
    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
            <h3 class="h6 fw-bold mb-0" style="color: #e2be6f;">
                Piso {{ $floor }}
                <span class="text-muted fw-normal small">({{ $floorRooms->count() }} {{ $floorRooms->count() === 1 ? 'habitación' : 'habitaciones' }})</span>
            </h3>
        </div>

        <div class="row g-3">
            @foreach($floorRooms as $room)
                @php
                    $badgeClass = match($room->status) {
                        'disponible' => 'bg-success',
                        'ocupada' => 'bg-danger',
                        'limpieza' => 'bg-warning text-dark',
                        default => 'bg-secondary',
                    };

                    $reservaActiva = $room->reservations->firstWhere('status', 'checkin')
                        ?? $room->reservations->firstWhere('status', 'confirmada');
                @endphp

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <div class="card border-0 shadow-sm h-100" style="background-color: #1c1829; color: #f8f9fa;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h4 fw-bold mb-0">Hab. {{ $room->number }}</span>
                                    <span class="badge {{ $badgeClass }} text-uppercase">{{ $room->status }}</span>
                                </div>
                                <p class="text-secondary small mb-1">Piso {{ $room->floor }} · {{ $room->type }}</p>
                                <p class="fw-semibold mb-2">S/ {{ number_format($room->price_per_night, 2) }} <span class="text-secondary fw-normal small">/ noche</span></p>

                                @if($room->notes)
                                    <p class="small text-secondary mb-2">{{ $room->notes }}</p>
                                @endif

                                @if($reservaActiva)
                                    <div class="border border-secondary rounded py-2 px-2 mb-3 small" style="background-color: #14111d;">
                                        <div class="fw-semibold">
                                            {{ $reservaActiva->guest?->full_name ?? $reservaActiva->guest_name }}
                                        </div>
                                        <div class="text-secondary">
                                            {{ strtoupper($reservaActiva->status) }} · Salida: {{ $reservaActiva->check_out?->format('d/m/Y') }}
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div>
                                @if($room->status === 'limpieza')
                                    <form method="POST" action="{{ route('rooms.updateStatus', $room) }}" class="mb-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="disponible">
                                        <button type="submit" class="btn btn-sm btn-success w-100">
                                            <i class="bi bi-check-circle"></i> Marcar disponible
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('rooms.updateStatus', $room) }}" class="d-flex gap-2 mb-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm bg-dark text-light border-secondary">
                                        <option value="disponible" @selected($room->status === 'disponible')>Disponible</option>
                                        <option value="ocupada" @selected($room->status === 'ocupada')>Ocupada</option>
                                        <option value="limpieza" @selected($room->status === 'limpieza')>Limpieza</option>
                                        <option value="mantenimiento" @selected($room->status === 'mantenimiento')>Mantenimiento</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-light">OK</button>
                                </form>

                                <div class="d-flex gap-2 pt-2 border-top border-secondary">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-light flex-fill"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editRoomModal-{{ $room->id }}">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </button>

                                    <form method="POST"
                                          action="{{ route('rooms.destroy', $room) }}"
                                          onsubmit="return confirm('¿Eliminar la Hab. {{ $room->number }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal de edición --}}
                <div class="modal fade" id="editRoomModal-{{ $room->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('rooms.update', $room) }}" class="modal-content bg-dark text-light">
                            @csrf
                            @method('PUT')
                            <div class="modal-header border-secondary">
                                <h5 class="modal-title">Editar Hab. {{ $room->number }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body row g-3">
                                <div class="col-6">
                                    <label class="form-label">Número</label>
                                    <input type="text" name="number" class="form-control" value="{{ old('number', $room->number) }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Piso</label>
                                    <input type="number" name="floor" min="1" max="30" class="form-control" value="{{ old('floor', $room->floor) }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Tipo</label>
                                    <select name="type" class="form-select" required>
                                        @foreach(['Simple', 'Doble', 'Matrimonial', 'Suite Emperador'] as $tipo)
                                            <option value="{{ $tipo }}" @selected($room->type === $tipo)>{{ $tipo }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Tarifa / Noche (S/)</label>
                                    <input type="number" step="0.01" min="0" name="price_per_night" class="form-control" value="{{ old('price_per_night', $room->price_per_night) }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Estado</label>
                                    <select name="status" class="form-select" required>
                                        @foreach(['disponible', 'ocupada', 'limpieza', 'mantenimiento'] as $st)
                                            <option value="{{ $st }}" @selected($room->status === $st)>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Notas</label>
                                    <input type="text" name="notes" class="form-control" value="{{ old('notes', $room->notes) }}">
                                </div>
                            </div>
                            <div class="modal-footer border-secondary">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-sm fw-semibold" style="background-color: #e2be6f; color: #14111d;">Guardar cambios</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@empty
    <div class="alert alert-secondary text-center">No hay habitaciones registradas para este filtro.</div>
@endforelse
@stop