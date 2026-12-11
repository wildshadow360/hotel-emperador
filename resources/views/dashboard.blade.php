@extends('layouts.panel')

@section('page_title', 'Dashboard')
@section('page_heading', 'Resumen operativo · Hotel El Emperador')

@section('page_content')
<div class="alert alert-dark border-0 shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4" role="alert" style="background-color: #14111d; color: #f8f9fa;">
    <div>
        <i class="bi bi-stars me-1" style="color: #e2be6f;"></i>
        Bienvenido, <strong style="color: #e2be6f;">{{ auth()->user()->name }}</strong>
        <span class="badge text-bg-secondary text-uppercase ms-2">{{ auth()->user()->role }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('rooms.index') }}" class="btn btn-sm btn-outline-light">Ver Rack</a>
        <a href="{{ route('reservations.index') }}" class="btn btn-sm" style="background-color: #e2be6f; color: #14111d; font-weight: 600;">Nueva Reserva</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-door-open fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Disponibles</div>
                    <div class="h3 fw-bold mb-0">{{ $habitacionesDisponibles }} <span class="fs-6 text-muted fw-normal">/ {{ $totalHabitaciones }}</span></div>
                    <div class="small text-muted">Ocupadas: {{ $habitacionesOcupadas }} · Limpieza: {{ $habitacionesLimpieza }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="bi bi-key fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Ocupadas</div>
                    <div class="h3 fw-bold mb-0">{{ $habitacionesOcupadas }}</div>
                    <div class="small text-muted">En uso actualmente</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-calendar-check fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Reservas activas</div>
                    <div class="h3 fw-bold mb-0">{{ $reservasActivas }}</div>
                    <div class="small text-muted">Confirmadas y en check-in</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Ingresos cobrados (hoy)</div>
                    <div class="h4 fw-bold text-success mb-0">S/ {{ number_format($ingresosHoy ?? 0, 2) }}</div>
                    <div class="small text-muted">Acumulado: <strong>S/ {{ number_format($ingresosConfirmados ?? 0, 2) }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-body d-flex align-items-center justify-content-between">
        <h2 class="h6 mb-0 fw-semibold">Últimas reservas registradas</h2>
        <a href="{{ route('reservations.index') }}" class="btn btn-sm btn-outline-dark">Ver todas</a>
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
                        <th>Total</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ultimasReservas as $res)
                        @php
                            $badge = match($res->status) {
                                'confirmada' => 'bg-primary',
                                'checkin' => 'bg-success',
                                'checkout' => 'bg-secondary',
                                default => 'bg-danger',
                            };
                        @endphp
                        <tr>
                            <td>{{ $res->id }}</td>
                            <td class="fw-semibold">{{ $res->guest?->full_name ?? $res->guest_name }}</td>
                            <td>Hab. {{ $res->room?->number ?? '—' }}</td>
                            <td>{{ $res->check_in?->format('d/m/Y') }}</td>
                            <td>{{ $res->check_out?->format('d/m/Y') }}</td>
                            <td class="fw-semibold">S/ {{ number_format($res->total_amount, 2) }}</td>
                            <td><span class="badge {{ $badge }} text-uppercase">{{ $res->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Aún no hay reservas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop