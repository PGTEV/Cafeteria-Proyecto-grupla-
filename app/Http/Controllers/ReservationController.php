<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations = Reservation::with(['table', 'user'])
            ->latest()
            ->get();

        $todayReservations = Reservation::today()
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('reservation_time')
            ->get();

        return view('reservations.index', compact('reservations', 'todayReservations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tables = Table::where('is_available', true)->get();
        return view('reservations.create', compact('tables'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'customer_name' => 'required|string|max:255',
        'customer_phone' => 'required|string|max:20',
        'customer_email' => 'nullable|email|max:255',
        'guest_count' => 'required|integer|min:1|max:12', // Cambiado de 20 a 12
        'reservation_date' => 'required|date|after_or_equal:today',
        'reservation_time' => 'required',
        'table_id' => 'required|exists:tables,id',
        'special_requests' => 'nullable|string|max:500',
        ]);

        // Verificar disponibilidad de la mesa
        $table = Table::find($request->table_id);
        if (!$table->isAvailable($request->reservation_date, $request->reservation_time)) {
            return back()->withErrors(['table_id' => 'La mesa seleccionada no está disponible para la fecha y hora elegida.'])->withInput();
        }

        // Verificar capacidad de la mesa
        if ($request->guest_count > $table->capacity) {
            return back()->withErrors(['guest_count' => 'La mesa seleccionada tiene capacidad para ' . $table->capacity . ' personas.'])->withInput();
        }

        Reservation::create([
            'user_id' => Auth::id(),
            'table_id' => $request->table_id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'guest_count' => $request->guest_count,
            'reservation_date' => $request->reservation_date,
            'reservation_time' => $request->reservation_time,
            'special_requests' => $request->special_requests,
            'status' => 'pending',
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reserva creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        $reservation->load(['table', 'user']);
        return view('reservations.show', compact('reservation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reservation $reservation)
    {
        $tables = Table::where('available', true)->get();
        $reservation->load('table');
        return view('reservations.edit', compact('reservation', 'tables'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'guest_count' => 'required|integer|min:1|max:12',
            'reservation_date' => 'required|date',
            'reservation_time' => 'required',
            'table_id' => 'required|exists:tables,id',
            'special_requests' => 'nullable|string|max:500',
            'status' => 'required|in:confirmed,pending,cancelled,completed',
        ]);

        // Verificar disponibilidad de la mesa (excluyendo la reserva actual)
        $table = Table::find($request->table_id);
        $existingReservation = Reservation::where('table_id', $request->table_id)
            ->where('reservation_date', $request->reservation_date)
            ->where('reservation_time', $request->reservation_time)
            ->where('id', '!=', $reservation->id)
            ->whereIn('status', ['confirmed', 'pending'])
            ->exists();

        if ($existingReservation) {
            return back()->withErrors(['table_id' => 'La mesa seleccionada no está disponible para la fecha y hora elegida.'])->withInput();
        }

        // Verificar capacidad de la mesa
        if ($request->guest_count > $table->capacity) {
            return back()->withErrors(['guest_count' => 'La mesa seleccionada tiene capacidad para ' . $table->capacity . ' personas.'])->withInput();
        }

        $reservation->update($request->all());

        return redirect()->route('reservations.index')->with('success', 'Reserva actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Reserva eliminada exitosamente.');
    }

    /**
     * Cambiar el estado de la reserva
     */
    public function updateStatus(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:confirmed,pending,cancelled,completed',
        ]);

        $reservation->update(['status' => $request->status]);

        return redirect()->route('reservations.index')->with('success', 'Estado de la reserva actualizado.');
    }

    /**
     * Mostrar calendario de reservas
     */
    public function calendar(Request $request)
{
    // Configurar localización en español
    Carbon::setLocale('es');
    
    $year = $request->input('year', now()->year);
    $month = $request->input('month', now()->month);

    // Fechas para navegación
    $currentDate = Carbon::create($year, $month, 1);
    $prevDate = (clone $currentDate)->subMonth();
    $nextDate = (clone $currentDate)->addMonth();

    // Obtener reservas del mes
    $reservations = Reservation::with('table')
        ->whereYear('reservation_date', $year)
        ->whereMonth('reservation_date', $month)
        ->whereIn('status', ['confirmed', 'pending'])
        ->orderBy('reservation_date')
        ->orderBy('reservation_time')
        ->get();

    // Construir calendario
    $startDate = (clone $currentDate)->startOfMonth()->startOfWeek(Carbon::MONDAY);
    $endDate = (clone $currentDate)->endOfMonth()->endOfWeek(Carbon::SUNDAY);

    $calendar = [];
    $currentDay = (clone $startDate);

    while ($currentDay <= $endDate) {
        $dayReservations = $reservations->filter(function ($reservation) use ($currentDay) {
            return $reservation->reservation_date->format('Y-m-d') === $currentDay->format('Y-m-d');
        });

        $calendar[] = [
            'date' => $currentDay->format('Y-m-d'),
            'day' => $currentDay->day,
            'isToday' => $currentDay->isToday(),
            'isCurrentMonth' => $currentDay->month == $month,
            'reservations' => $dayReservations,
        ];

        $currentDay->addDay();
    }

    // Variables adicionales para la vista
    $currentMonth = $currentDate->translatedFormat('F'); // Nombre del mes en español
    $currentYear = $currentDate->format('Y');
    $prevYear = $prevDate->format('Y');
    $prevMonth = $prevDate->format('m');
    $nextYear = $nextDate->format('Y');
    $nextMonth = $nextDate->format('m');

    return view('reservations.calendar', compact(
        'calendar',
        'currentDate',
        'prevDate',
        'nextDate',
        'currentMonth',
        'currentYear',
        'prevYear',
        'prevMonth',
        'nextYear',
        'nextMonth'
    ));
}
    /**
     * Verificar disponibilidad de mesas
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'reservation_date' => 'required|date',
            'reservation_time' => 'required',
            'guest_count' => 'required|integer|min:1',
        ]);

        $availableTables = Table::getAvailableTables(
            $request->reservation_date,
            $request->reservation_time,
            $request->guest_count
        );

        return response()->json([
            'available_tables' => $availableTables,
            'count' => $availableTables->count(),
        ]);
    }
}