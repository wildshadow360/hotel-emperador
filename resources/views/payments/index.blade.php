@extends('layouts.panel')

@section('page_title', 'Pagos y Caja')
@section('page_heading', 'Pagos y comprobantes · Hotel El Emperador')

@section('page_content')
@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm" role="alert">
        <strong>Revisa los datos del pago:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total cobrado acumulado</div>
                <div class="h3 fw-bold text-success mb-0">S/ {{ number_format($totalCobrado, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Reservas con saldo pendiente</div>
                <div class="h3 fw-bold mb-0" style="color: #e2be6f;">{{ $reservations->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Comprobantes emitidos</div>
                <div class="h3 fw-bold mb-0">{{ $payments->total() }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-body">
        <h2 class="h6 mb-0 fw-semibold">Registrar pago / adelanto</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('payments.store') }}" class="row g-3" id="form-pago">
            @csrf

            <div class="col-12 col-md-5">
                <label for="reservation_id" class="form-label">Reserva con saldo pendiente</label>
                <select id="reservation_id" name="reservation_id" class="form-select" required>
                    <option value="">Selecciona una reserva</option>
                    @foreach($reservations as $res)
                        @php
                            $guestLabel = $res->guest?->full_name ?? $res->guest_name;
                        @endphp
                        <option value="{{ $res->id }}"
                                data-balance="{{ $res->balance_due }}"
                                @selected(old('reservation_id') == $res->id)>
                            #{{ $res->id }} · {{ $guestLabel }} (Hab. {{ $res->room?->number }}) — Saldo: S/ {{ number_format($res->balance_due, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="receipt_type" class="form-label">Comprobante</label>
                <select id="receipt_type" name="receipt_type" class="form-select" required>
                    <option value="BOLETA" @selected(old('receipt_type', 'BOLETA') === 'BOLETA')>Boleta</option>
                    <option value="FACTURA" @selected(old('receipt_type') === 'FACTURA')>Factura</option>
                    <option value="RECIBO" @selected(old('receipt_type') === 'RECIBO')>Recibo</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="payment_method" class="form-label">Medio de pago</label>
                <select id="payment_method" name="payment_method" class="form-select" required>
                    <option value="efectivo" @selected(old('payment_method', 'efectivo') === 'efectivo')>Efectivo</option>
                    <option value="yape_plin" @selected(old('payment_method') === 'yape_plin')>Yape / Plin</option>
                    <option value="tarjeta" @selected(old('payment_method') === 'tarjeta')>Tarjeta</option>
                    <option value="transferencia" @selected(old('payment_method') === 'transferencia')>Transferencia</option>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label for="amount" class="form-label">Monto a cobrar (S/)</label>
                <input type="number"
                       step="0.01"
                       min="0.50"
                       id="amount"
                       name="amount"
                       class="form-control"
                       value="{{ old('amount') }}"
                       required>
            </div>

            <div class="col-6 col-md-4">
                <label for="reference" class="form-label">N° Operación / Referencia</label>
                <input type="text"
                       id="reference"
                       name="reference"
                       class="form-control"
                       value="{{ old('reference') }}"
                       placeholder="Opcional (Yape, POS, transferencia)">
            </div>

            <div class="col-12 col-md-8">
                <label for="notes" class="form-label">Observaciones de caja</label>
                <input type="text"
                       id="notes"
                       name="notes"
                       class="form-control"
                       value="{{ old('notes') }}"
                       placeholder="Ej. Adelanto 50%, pago completo al check-out">
            </div>

            <div class="col-12 text-end">
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-cash-coin"></i> Registrar pago
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h6 mb-0 fw-semibold">Historial de pagos y comprobantes</h2>
        <form method="GET" action="{{ route('payments.index') }}" class="d-flex gap-2">
            <select name="payment_method" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todos los medios</option>
                <option value="efectivo" @selected($method === 'efectivo')>Efectivo</option>
                <option value="yape_plin" @selected($method === 'yape_plin')>Yape / Plin</option>
                <option value="tarjeta" @selected($method === 'tarjeta')>Tarjeta</option>
                <option value="transferencia" @selected($method === 'transferencia')>Transferencia</option>
            </select>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Comprobante</th>
                        <th>Reserva / Huésped</th>
                        <th>Habitación</th>
                        <th>Medio</th>
                        <th>Referencia</th>
                        <th>Monto</th>
                        <th>Fecha</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td class="fw-semibold">{{ $pay->receipt_number }} <span class="badge text-bg-secondary ms-1">{{ $pay->receipt_type }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $pay->reservation?->guest?->full_name ?? $pay->reservation?->guest_name ?? '—' }}</div>
                                <div class="text-muted small">Reserva #{{ $pay->reservation_id }}</div>
                            </td>
                            <td>Hab. {{ $pay->reservation?->room?->number ?? '—' }}</td>
                            <td class="text-uppercase small">{{ str_replace('_', ' / ', $pay->payment_method) }}</td>
                            <td>{{ $pay->reference ?? '—' }}</td>
                            <td class="fw-semibold text-success">S/ {{ number_format($pay->amount, 2) }}</td>
                            <td>{{ $pay->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('payments.receipt', $pay) }}" target="_blank" class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-printer"></i> Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">No hay pagos registrados aún.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-body">
        {{ $payments->links() }}
    </div>
</div>
@stop

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const resSelect = document.getElementById('reservation_id');
    const amountInput = document.getElementById('amount');

    resSelect.addEventListener('change', function () {
        const opt = resSelect.options[resSelect.selectedIndex];
        if (!opt || !opt.dataset.balance) {
            return;
        }
        const balance = parseFloat(opt.dataset.balance);
        if (!Number.isNaN(balance) && balance > 0) {
            amountInput.value = balance.toFixed(2);
        }
    });
});
</script>
@endpush