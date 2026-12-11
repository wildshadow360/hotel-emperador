<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmpleadoController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'string', Rule::in(['administrador', 'recepcionista', 'limpieza'])],
        ]);

        $buscar = trim((string) $request->input('buscar', ''));
        $role = (string) $request->input('role', '');

        $empleados = User::query()
            ->select(['id', 'name', 'email', 'role', 'created_at'])
            ->when($buscar !== '', function (Builder $query) use ($buscar) {
                $query->where(function (Builder $sub) use ($buscar) {
                    $sub->where('name', 'like', "%{$buscar}%")
                        ->orWhere('email', 'like', "%{$buscar}%");
                });
            })
            ->when($role !== '', function (Builder $query) use ($role) {
                $query->where('role', $role);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('empleados.index', compact('empleados', 'buscar', 'role'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', 'string', Rule::in(['administrador', 'recepcionista', 'limpieza'])],
            'password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('empleados.index')
            ->with('status', 'Empleado registrado correctamente.');
    }

    public function destroy(User $empleado): RedirectResponse
    {
        if ($empleado->id === auth()->id()) {
            return redirect()
                ->route('empleados.index')
                ->with('error', 'No puedes eliminar tu propio usuario activo.');
        }

        $empleado->delete();

        return redirect()
            ->route('empleados.index')
            ->with('status', 'Empleado eliminado correctamente.');
    }
}