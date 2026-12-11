<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $method = (string) $request->input('payment_method', '');

        $payments = Payment::query()
            ->with(['reservation.room', 'reservation.guest', 'user'])
            ->when($method !== '', fn ($q) => $q->where('payment_method', $method))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $reservations = Reservation::query()
            ->with(['room', 'guest'])
            ->withSum('payments as paid_amount', 'amount')
            ->where('status', '!=', 'cancelada')
            ->orderByDesc('id')
            ->get()
            ->map(function (Reservation $res) {
                $paid = (float) ($res->paid_amount ?? 0);
                $res->paid_total = round($paid, 2);
                $res->balance_due = max(0, round((float) $res->total_amount - $paid, 2));
                return $res;
            })
            ->filter(fn (Reservation $res) => $res->balance_due > 0);

        $totalCobrado = (float) Payment::sum('amount');

        return view('payments.index', compact('payments', 'reservations', 'method', 'totalCobrado'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reservation_id' => ['required', 'integer', 'exists:reservations,id'],
            'receipt_type' => ['required', Rule::in(['BOLETA', 'FACTURA', 'RECIBO'])],
            'payment_method' => ['required', Rule::in(['efectivo', 'yape_plin', 'tarjeta', 'transferencia'])],
            'amount' => ['required', 'numeric', 'min:0.50'],
            'reference' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        return DB::transaction(function () use ($validated) {
            $reservation = Reservation::query()
                ->withSum('payments as paid_amount', 'amount')
                ->lockForUpdate()
                ->findOrFail($validated['reservation_id']);

            if ($reservation->status === 'cancelada') {
                return back()
                    ->withInput()
                    ->withErrors(['reservation_id' => 'No se pueden registrar pagos en una reserva cancelada.']);
            }

            $paidSoFar = (float) ($reservation->paid_amount ?? 0);
            $pending = round((float) $reservation->total_amount - $paidSoFar, 2);
            $amount = round((float) $validated['amount'], 2);

            if ($amount > $pending + 0.01) {
                return back()
                    ->withInput()
                    ->withErrors(['amount' => "El monto supera el saldo pendiente de S/ " . number_format($pending, 2) . "."]);
            }

            $prefix = match ($validated['receipt_type']) {
                'FACTURA' => 'F001-',
                'RECIBO' => 'R001-',
                default => 'B001-',
            };

            $nextNumber = (Payment::max('id') ?? 0) + 1;
            $receiptNumber = $prefix . str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);

            Payment::create([
                'reservation_id' => $reservation->id,
                'user_id' => auth()->id(),
                'receipt_number' => $receiptNumber,
                'receipt_type' => $validated['receipt_type'],
                'payment_method' => $validated['payment_method'],
                'amount' => $amount,
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            return redirect()
                ->route('payments.index')
                ->with('status', "Pago de S/ " . number_format($amount, 2) . " registrado ({$receiptNumber}).");
        });
    }

    public function receipt(Payment $payment): View
    {
        $payment->load(['reservation.room', 'reservation.guest', 'user']);

        $totalPaid = (float) Payment::where('reservation_id', $payment->reservation_id)->sum('amount');
        $reservationTotal = (float) ($payment->reservation?->total_amount ?? 0);
        $balanceDue = max(0, round($reservationTotal - $totalPaid, 2));

        return view('payments.receipt', compact('payment', 'totalPaid', 'balanceDue'));
    }
}