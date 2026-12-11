<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalHabitaciones = Room::count();
        $habitacionesDisponibles = Room::where('status', 'disponible')->count();
        $habitacionesOcupadas = Room::where('status', 'ocupada')->count();
        $habitacionesLimpieza = Room::where('status', 'limpieza')->count();

        $reservasActivas = Reservation::whereIn('status', ['confirmada', 'checkin'])->count();
        $ingresosConfirmados = (float) Payment::sum('amount');
        $ingresosHoy = (float) Payment::whereDate('created_at', today())->sum('amount');

        $ultimasReservas = Reservation::query()
            ->with('room')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $totalUsuarios = User::count();

        return view('dashboard', compact(
            'totalHabitaciones',
            'habitacionesDisponibles',
            'habitacionesOcupadas',
            'habitacionesLimpieza',
            'reservasActivas',
            'ingresosConfirmados',
            'ingresosHoy',
            'ultimasReservas',
            'totalUsuarios'
        ));
    }
}