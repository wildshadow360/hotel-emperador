<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $estado = (string) $request->input('status', '');

        $rooms = Room::query()
            ->with([
                'reservations' => function ($query) {
                    $query->with('guest')
                        ->whereIn('status', ['checkin', 'confirmada'])
                        ->orderBy('check_in');
                },
            ])
            ->when($estado !== '', fn ($q) => $q->where('status', $estado))
            ->orderBy('floor')
            ->orderBy('number')
            ->get();

        $conteos = [
            'total' => Room::count(),
            'disponible' => Room::where('status', 'disponible')->count(),
            'ocupada' => Room::where('status', 'ocupada')->count(),
            'limpieza' => Room::where('status', 'limpieza')->count(),
            'mantenimiento' => Room::where('status', 'mantenimiento')->count(),
        ];

        return view('rooms.index', compact('rooms', 'estado', 'conteos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:20', 'unique:rooms,number'],
            'floor' => ['required', 'integer', 'min:1', 'max:30'],
            'type' => ['required', 'string', 'max:40'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['disponible', 'ocupada', 'limpieza', 'mantenimiento'])],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        Room::create($validated);

        return redirect()
            ->route('rooms.index')
            ->with('status', 'Habitación registrada correctamente.');
    }

    public function updateStatus(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['disponible', 'ocupada', 'limpieza', 'mantenimiento'])],
        ]);

        $room->update(['status' => $validated['status']]);

        return redirect()
            ->route('rooms.index')
            ->with('status', "Estado de la habitación {$room->number} actualizado.");
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:20', Rule::unique('rooms', 'number')->ignore($room->id)],
            'floor' => ['required', 'integer', 'min:1', 'max:30'],
            'type' => ['required', 'string', 'max:40'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['disponible', 'ocupada', 'limpieza', 'mantenimiento'])],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $room->update($validated);

        return redirect()
            ->route('rooms.index')
            ->with('status', "Habitación {$room->number} actualizada.");
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->reservations()->exists()) {
            return redirect()
                ->route('rooms.index')
                ->withErrors(['room' => "No se puede eliminar la Hab. {$room->number} porque tiene reservas asociadas."]);
        }

        $number = $room->number;
        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('status', "Habitación {$number} eliminada.");
    }
}