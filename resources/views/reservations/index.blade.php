@extends('layouts.panel')

@section('page_title', 'Reservas')
@section('page_heading', 'Gestión de reservas')

@section('page_content')
@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm" role="alert">
        <strong>Revisa los datos ingresados:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-body">
        <h2 class="h6 mb-0 fw-semibold">Nueva reserva</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('reservations.store') }}" class="row g-3" id="form-reserva">
            @csrf

            <div class="col-12 col-md-4">
                <label for="guest_id" class="form-label">Huésped registrado (opcional)</label>
                <select id="guest_id" name="guest_id" class="form-select">
                    <option value="">-- Huésped nuevo / escribir abajo --</option>
                    @foreach($guests as $guest)
                        <option value="{{ $guest->id }}"
                                data-name="{{ $guest->full_name }}"
                                data-document="{{ $guest->document_number }}"
                                data-phone="{{ $guest->phone }}"
                                @selected(old('guest_id') == $guest->id)>
                            {{ $guest->full_name }} ({{ $guest->document_type }}: {{ $guest->document_number }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label for="guest_name" class="form-label">Nombre del huésped</label>
                <input type="text"
                       id="guest_name"
                       name="guest_name"
                       class="form-control"
                       value="{{ old('guest_name') }}"
                       placeholder="Nombre y apellido">
            </div>

            <div class="col-6 col-md-2">
                <label for="guest_document" class="form-label">DNI / Doc.</label>
                <input type="text"
                       id="guest_document"
                       name="guest_document"
                       class="form-control"
                       value="{{ old('guest_document') }}"
                       placeholder="Opcional">
            </div>

            <div class="col-6 col-md-2">
                <label for="guest_phone" class="form-label">Teléfono</label>
                <input type="text"
                       id="guest_phone"
                       name="guest_phone"
                       class="form-control"
                       value="{{ old('guest_phone') }}"
                       placeholder="Opcional">
            </div>

            <div class="col-12 col-md-4">
                <label for="room_id" class="form-label">Habitación</label>
                <select id="room_id" name="room_id" class="form-select" required>
                    <option value="">Selecciona una habitación</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}"
                                data-price="{{ $room->price_per_night }}"
                                @selected(old('room_id') == $room->id)>
                            Hab. {{ $room->number }} · {{ $room->type }} (S/ {{ number_format($room->price_per_night, 2) }}/noche)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="check_in" class="form-label">Check-in</label>
                <input type="date"
                       id="check_in"
                       name="check_in"
                       class="form-control"
                       value="{{ old('check_in', now()->toDateString()) }}"
                       required>
            </div>

            <div class="col-6 col-md-2">
                <label for="check_out" class="form-label">Check-out</label>
                <input type="date"
                       id="check_out"
                       name="check_out"
                       class="form-control"
                       value="{{ old('check_out', now()->addDay()->toDateString()) }}"
                       required>
            </div>

            <div class="col-12 col-md-4">
                <label for="notes" class="form-label">Observaciones</label>
                <input type="text"
                       id="notes"
                       name="notes"
                       class="form-control"
                       value="{{ old('notes') }}"
                       placeholder="Hora estimada de llegada, cama extra, etc.">
            </div>

            <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                <div class="text-muted small" id="resumen-tarifa">
                    Total estimado: <strong>S/ 0.00</strong> (0 noches)
                </div>
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-calendar-plus"></i> Registrar reserva
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h6 mb-0 fw-semibold">Listado de reservas</h2>
        <form method="GET" action="{{ route('reservations.index') }}" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todos los estados</option>
                <option value="confirmada" @selected($estado === 'confirmada')>Confirmada</option>
                <option value="checkin" @selected($estado === 'checkin')>Check-in</option>
                <option value="checkout" @selected($estado === 'checkout')>Check-out</option>
                <option value="cancelada" @selected($estado === 'cancelada')>Cancelada</option>
            </select>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Huésped</th>
                        <th>Habitación</th>
                        <th>Ingreso</th>
                        <th>Salida</th>
                        <th>Noches</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $res)
                        @php
                            $badge = match($res->status) {
                                'confirmada' => 'bg-primary',
                                'checkin' => 'bg-success',
                                'checkout' => 'bg-secondary',
                                default => 'bg-danger',
                            };
                        @endphp
                        <tr>
                            <td>{{ $reservations->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold">{{ $res->guest?->full_name ?? $res->guest_name }}</div>
                                @if($res->guest_document || $res->guest_phone)
                                    <div class="text-muted small">{{ $res->guest_document }} {{ $res->guest_phone ? '· ' . $res->guest_phone : '' }}</div>
                                @endif
                            </td>
                            <td>Hab. {{ $res->room?->number }} <span class="text-muted small">({{ $res->room?->type }})</span></td>
                            <td>{{ $res->check_in?->format('d/m/Y') }}</td>
                            <td>{{ $res->check_out?->format('d/m/Y') }}</td>
                            <td>{{ $res->nights }}</td>
                            <td class="fw-semibold">S/ {{ number_format($res->total_amount, 2) }}</td>
                            <td><span class="badge {{ $badge }} text-uppercase">{{ $res->status }}</span></td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('reservations.updateStatus', $res) }}" class="d-inline-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="confirmada" @selected($res->status === 'confirmada')>Confirmada</option>
                                        <option value="checkin" @selected($res->status === 'checkin')>Check-in</option>
                                        <option value="checkout" @selected($res->status === 'checkout')>Check-out</option>
                                        <option value="cancelada" @selected($res->status === 'cancelada')>Cancelada</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-dark">OK</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">No hay reservas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-body">
        {{ $reservations->links() }}
    </div>
</div>
@stop

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const roomSelect = document.getElementById('room_id');
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const resumenEl = document.getElementById('resumen-tarifa');

    const guestSelect = document.getElementById('guest_id');
    const guestNameInput = document.getElementById('guest_name');
    const guestDocInput = document.getElementById('guest_document');
    const guestPhoneInput = document.getElementById('guest_phone');

    function calcularResumen() {
        const selectedOption = roomSelect.options[roomSelect.selectedIndex];
        const price = selectedOption ? parseFloat(selectedOption.dataset.price || '0') : 0;

        if (!checkInInput.value || !checkOutInput.value) {
            resumenEl.innerHTML = 'Total estimado: <strong>S/ 0.00</strong> (0 noches)';
            return;
        }

        const start = new Date(checkInInput.value + 'T00:00:00');
        const end = new Date(checkOutInput.value + 'T00:00:00');
        const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));

        if (diffDays <= 0 || Number.isNaN(diffDays)) {
            resumenEl.innerHTML = 'Total estimado: <strong>S/ 0.00</strong> (0 noches)';
            return;
        }

        const total = diffDays * (Number.isNaN(price) ? 0 : price);
        const labelNoches = diffDays === 1 ? '1 noche' : `${diffDays} noches`;
        resumenEl.innerHTML = `Total estimado: <strong>S/ ${total.toFixed(2)}</strong> (${labelNoches})`;
    }

    guestSelect.addEventListener('change', function () {
        const opt = guestSelect.options[guestSelect.selectedIndex];
        if (!opt || !opt.value) {
            return;
        }
        guestNameInput.value = opt.dataset.name || '';
        guestDocInput.value = opt.dataset.document || '';
        guestPhoneInput.value = opt.dataset.phone || '';
    });

    roomSelect.addEventListener('change', calcularResumen);
    checkInInput.addEventListener('change', calcularResumen);
    checkOutInput.addEventListener('change', calcularResumen);
    calcularResumen();
});
</script>
@endpush