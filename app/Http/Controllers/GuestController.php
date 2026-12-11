<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'document_type' => ['nullable', 'string', Rule::in(['DNI', 'RUC', 'PASAPORTE', 'CE'])],
        ]);

        $buscar = trim((string) $request->input('buscar', ''));
        $documentType = (string) $request->input('document_type', '');

        $guests = Guest::query()
            ->withCount('reservations')
            ->when($buscar !== '', function (Builder $query) use ($buscar) {
                $query->where(function (Builder $sub) use ($buscar) {
                    $sub->where('full_name', 'like', "%{$buscar}%")
                        ->orWhere('document_number', 'like', "%{$buscar}%")
                        ->orWhere('phone', 'like', "%{$buscar}%");
                });
            })
            ->when($documentType !== '', function (Builder $query) use ($documentType) {
                $query->where('document_type', $documentType);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('guests.index', compact('guests', 'buscar', 'documentType'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'document_type' => ['required', 'string', Rule::in(['DNI', 'RUC', 'PASAPORTE', 'CE'])],
            'document_number' => ['required', 'string', 'max:30', 'unique:guests,document_number'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Guest::create($validated);

        return redirect()
            ->route('guests.index')
            ->with('status', 'Huésped registrado correctamente.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        $guest->delete();

        return redirect()
            ->route('guests.index')
            ->with('status', 'Registro de huésped eliminado.');
    }
}