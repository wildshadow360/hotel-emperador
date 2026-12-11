<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $payment->receipt_number }} · Hotel El Emperador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f5f7; color: #14111d; }
        .receipt-box { max-width: 480px; margin: 24px auto; background: #fff; border-top: 5px solid #e2be6f; }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .receipt-box { margin: 0; box-shadow: none !important; max-width: 100%; }
        }
    </style>
</head>
<body>
<div class="receipt-box p-4 shadow-sm rounded">
    <div class="text-center border-bottom pb-3 mb-3">
        <h1 class="h4 fw-bold mb-0">HOTEL EL EMPERADOR</h1>
        <div class="small text-muted">Comprobante interno de alojamiento</div>
        <div class="mt-2">
            <span class="badge bg-dark text-warning">{{ $payment->receipt_type }} · {{ $payment->receipt_number }}</span>
        </div>
    </div>

    <div class="small mb-3">
        <div class="d-flex justify-content-between">
            <span class="text-muted">Fecha de emisión:</span>
            <strong>{{ $payment->created_at?->format('d/m/Y H:i') }}</strong>
        </div>
        <div class="d-flex justify-content-between">
            <span class="text-muted">Huésped:</span>
            <strong>{{ $payment->reservation?->guest?->full_name ?? $payment->reservation?->guest_name }}</strong>
        </div>
        @if($payment->reservation?->guest_document)
            <div class="d-flex justify-content-between">
                <span class="text-muted">Documento:</span>
                <span>{{ $payment->reservation->guest_document }}</span>
            </div>
        @endif
        <div class="d-flex justify-content-between">
            <span class="text-muted">Habitación:</span>
            <span>Hab. {{ $payment->reservation?->room?->number }} ({{ $payment->reservation?->room?->type }})</span>
        </div>
        <div class="d-flex justify-content-between">
            <span class="text-muted">Estadía:</span>
            <span>{{ $payment->reservation?->check_in?->format('d/m/Y') }} al {{ $payment->reservation?->check_out?->format('d/m/Y') }} ({{ $payment->reservation?->nights }} noche(s))</span>
        </div>
    </div>

    <table class="table table-sm border-top border-bottom small mb-3">
        <tbody>
            <tr>
                <td class="text-muted">Medio de pago</td>
                <td class="text-end text-uppercase fw-semibold">{{ str_replace('_', ' / ', $payment->payment_method) }}</td>
            </tr>
            @if($payment->reference)
                <tr>
                    <td class="text-muted">N° Operación</td>
                    <td class="text-end">{{ $payment->reference }}</td>
                </tr>
            @endif
            <tr>
                <td class="text-muted">Monto abonado hoy</td>
                <td class="text-end fs-5 fw-bold text-success">S/ {{ number_format($payment->amount, 2) }}</td>
            </tr>
            <tr>
                <td class="text-muted">Total reserva / Saldo pendiente</td>
                <td class="text-end">S/ {{ number_format($payment->reservation?->total_amount ?? 0, 2) }} / <strong>S/ {{ number_format($balanceDue, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="small text-muted text-center mb-3">
        Atendido por: {{ $payment->user?->name ?? 'Recepción' }}
    </div>

    <div class="d-flex justify-content-center gap-2 no-print">
        <button type="button" onclick="window.print()" class="btn btn-dark btn-sm">Imprimir / Guardar PDF</button>
        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary btn-sm">Volver a Pagos</a>
    </div>
</div>
</body>
</html>