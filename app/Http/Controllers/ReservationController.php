<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $estado = (string) $request->input('status', '');

        $reservations = Reservation::query()
            ->with(['room', 'user', 'guest'])
            ->when($estado !== '', fn ($q) => $q->where('status', $estado))
            ->orderByDesc('check_in')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $rooms = Room::query()
            ->where('status', '!=', 'mantenimiento')
            ->orderBy('floor')
            ->orderBy('number')
            ->get();

        $guests = Guest::query()
            ->orderBy('full_name')
            ->get();

        return view('reservations.index', compact('reservations', 'rooms', 'guests', 'estado'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'guest_id' => ['nullable', 'integer', 'exists:guests,id'],
            'guest_name' => ['required_without:guest_id', 'nullable', 'string', 'max:120'],
            'guest_document' => ['nullable', 'string', 'max:30'],
            'guest_phone' => ['nullable', 'string', 'max:30'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'guest_name.required_without' => 'Selecciona un huésped registrado o escribe su nombre.',
            'check_out.after' => 'La fecha de salida debe ser posterior a la fecha de ingreso.',
        ]);

        $checkIn = Carbon::parse($validated['check_in'])->startOfDay();
        $checkOut = Carbon::parse($validated['check_out'])->startOfDay();
        $nights = max(1, $checkIn->diffInDays($checkOut));

        $guest = ! empty($validated['guest_id']) ? Guest::find($validated['guest_id']) : null;
        $guestId = $guest?->id;
        $guestName = $validated['guest_name'] ?? $guest?->full_name;
        $guestDocument = $validated['guest_document'] ?? $guest?->document_number;
        $guestPhone = $validated['guest_phone'] ?? $guest?->phone;

        return DB::transaction(function () use (
            $validated,
            $checkIn,
            $checkOut,
            $nights,
            $guestId,
            $guestName,
            $guestDocument,
            $guestPhone
        ) {
            $room = Room::query()->lockForUpdate()->findOrFail($validated['room_id']);

            if ($room->status === 'mantenimiento') {
                return back()
                    ->withInput()
                    ->withErrors(['room_id' => "La habitación {$room->number} está en mantenimiento."]);
            }

            $hayCruce = Reservation::query()
                ->where('room_id', $room->id)
                ->whereIn('status', ['confirmada', 'checkin'])
                ->where('check_in', '<', $checkOut->toDateString())
                ->where('check_out', '>', $checkIn->toDateString())
                ->exists();

            if ($hayCruce) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'check_in' => "La habitación {$room->number} ya tiene una reserva activa o confirmada en ese rango de fechas.",
                    ]);
            }

            $totalAmount = round($nights * (float) $room->price_per_night, 2);

            Reservation::create([
                'room_id' => $room->id,
                'user_id' => auth()->id(),
                'guest_id' => $guestId,
                'guest_name' => $guestName,
                'guest_document' => $guestDocument,
                'guest_phone' => $guestPhone,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'nights' => $nights,
                'total_amount' => $totalAmount,
                'status' => 'confirmada',
                'notes' => $validated['notes'] ?? null,
            ]);

            return redirect()
                ->route('reservations.index')
                ->with('status', "Reserva creada para {$guestName} ({$nights} noche(s) · S/ " . number_format($totalAmount, 2) . ").");
        });
    }

    public function storePublic(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cliente_nombre' => ['required', 'string', 'max:120'],
            'cliente_telefono' => ['required', 'string', 'max:30'],
            'tipo_habitacion' => ['required', 'string', 'max:100'],
            'fecha_ingreso' => ['required', 'date', 'after_or_equal:today'],
            'fecha_salida' => ['required', 'date', 'after:fecha_ingreso'],
            'notas' => ['nullable', 'string', 'max:500'],
        ], [
            'fecha_ingreso.after_or_equal' => 'La fecha de ingreso no puede ser anterior a hoy.',
            'fecha_salida.after' => 'La fecha de salida debe ser posterior a la fecha de ingreso.',
        ]);

        $checkIn = Carbon::parse($validated['fecha_ingreso'])->startOfDay();
        $checkOut = Carbon::parse($validated['fecha_salida'])->startOfDay();
        $nights = max(1, $checkIn->diffInDays($checkOut));

        $reservation = DB::transaction(function () use ($validated, $checkIn, $checkOut, $nights) {
            $guest = Guest::query()->firstOrCreate(
                ['phone' => $validated['cliente_telefono']],
                [
                    'full_name' => $validated['cliente_nombre'],
                    'document_number' => 'WEB-' . strtoupper(Str::random(6)),
                ]
            );

            $baseRoomQuery = Room::query()
                ->where('status', '!=', 'mantenimiento')
                ->whereDoesntHave('reservations', function ($query) use ($checkIn, $checkOut) {
                    $query->whereIn('status', ['confirmada', 'checkin'])
                        ->where('check_in', '<', $checkOut->toDateString())
                        ->where('check_out', '>', $checkIn->toDateString());
                });

            $room = (clone $baseRoomQuery)
                ->when($validated['tipo_habitacion'] === 'Habitación Simple', function ($q) {
                    $q->where('type', 'like', '%simple%');
                })
                ->when(str_contains($validated['tipo_habitacion'], 'Doble'), function ($q) {
                    $q->where(function ($sub) {
                        $sub->where('type', 'like', '%doble%')
                            ->orWhere('type', 'like', '%matrimonial%');
                    });
                })
                ->when(str_contains($validated['tipo_habitacion'], 'Suite') || str_contains($validated['tipo_habitacion'], 'Familiar'), function ($q) {
                    $q->where(function ($sub) {
                        $sub->where('type', 'like', '%suite%')
                            ->orWhere('type', 'like', '%familiar%');
                    });
                })
                ->orderBy('floor')
                ->orderBy('number')
                ->lockForUpdate()
                ->first();

            if (! $room) {
                $room = $baseRoomQuery
                    ->orderBy('floor')
                    ->orderBy('number')
                    ->lockForUpdate()
                    ->first();
            }

            if (! $room) {
                return null;
            }

            $totalAmount = round($nights * (float) $room->price_per_night, 2);
            $notaWeb = trim(($validated['notas'] ?? '') . ' [Reserva web: ' . $validated['cliente_nombre'] . ' - ' . $validated['cliente_telefono'] . ']');

            return Reservation::create([
                'room_id' => $room->id,
                'user_id' => null,
                'guest_id' => $guest->id,
                'guest_name' => $validated['cliente_nombre'],
                'guest_document' => $guest->document_number,
                'guest_phone' => $validated['cliente_telefono'],
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'nights' => $nights,
                'total_amount' => $totalAmount,
                'status' => 'confirmada',
                'notes' => $notaWeb,
            ]);
        });

        if (! $reservation) {
            return back()
                ->withInput()
                ->withErrors([
                    'fecha_ingreso' => 'No hay habitaciones disponibles para esas fechas. Prueba con otro rango de días.',
                ]);
        }

        return back()->with(
            'reserva_ok',
            '¡Reserva #' . $reservation->id . ' registrada para ' . $reservation->guest_name . ' en la Hab. ' . ($reservation->room->number ?? $reservation->room_id) . ' (' . $nights . ' noche(s) · S/ ' . number_format($reservation->total_amount, 2) . ').'
        );
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['confirmada', 'checkin', 'checkout', 'cancelada'])],
        ]);

        DB::transaction(function () use ($reservation, $validated) {
            $nuevoEstado = $validated['status'];
            $reservation->update(['status' => $nuevoEstado]);

            $room = $reservation->room;
            if ($room && $room->status !== 'mantenimiento') {
                if ($nuevoEstado === 'checkin') {
                    $room->update(['status' => 'ocupada']);
                } elseif ($nuevoEstado === 'checkout') {
                    $room->update(['status' => 'limpieza']);
                } elseif ($nuevoEstado === 'cancelada' && $room->status === 'ocupada') {
                    $room->update(['status' => 'disponible']);
                }
            }
        });

        return redirect()
            ->route('reservations.index')
            ->with('status', 'Estado de la reserva actualizado.');
    }
}