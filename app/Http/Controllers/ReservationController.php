<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    public function index()
    {
        $tables = Table::where('status', '!=', 'maintenance')->get();
        return view('reservations.index', compact('tables'));
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'guest_count' => 'required|integer|min:1|max:20',
        ]);

        $date = $request->reservation_date;
        $time = $request->reservation_time;
        $guests = $request->guest_count;

        // Check for tables that can accommodate guests and are not booked within 2 hours
        $bookedTableIds = Reservation::where('reservation_date', $date)
            ->whereIn('status', ['confirmed', 'pending'])
            ->whereNotNull('table_id')
            ->pluck('table_id');

        $availableTables = Table::where('status', '!=', 'maintenance')
            ->where('capacity', '>=', $guests)
            ->whereNotIn('id', $bookedTableIds)
            ->get();

        return response()->json([
            'status' => 'success',
            'available_count' => $availableTables->count(),
            'tables' => $availableTables,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'special_requests' => ['nullable', 'string', 'max:500'],
            'table_id' => ['nullable', 'exists:tables,id'],
        ]);

        $date = $validated['reservation_date'];
        $time = $validated['reservation_time'];
        $guests = $validated['guest_count'];

        // Automatically assign optimal table if none selected
        $selectedTableId = $validated['table_id'] ?? null;
        if (!$selectedTableId) {
            $bookedTableIds = Reservation::where('reservation_date', $date)
                ->whereIn('status', ['confirmed', 'pending'])
                ->whereNotNull('table_id')
                ->pluck('table_id');

            $bestTable = Table::where('status', '!=', 'maintenance')
                ->where('capacity', '>=', $guests)
                ->whereNotIn('id', $bookedTableIds)
                ->orderBy('capacity', 'asc')
                ->first();

            $selectedTableId = $bestTable ? $bestTable->id : null;
        }

        $code = 'RES-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $reservation = Reservation::create([
            'reservation_code' => $code,
            'user_id' => Auth::id(),
            'table_id' => $selectedTableId,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'reservation_date' => $date,
            'reservation_time' => $time,
            'guest_count' => $guests,
            'special_requests' => $validated['special_requests'] ?? null,
            'status' => 'confirmed',
        ]);

        return redirect()->route('reservation.confirmation', $reservation->reservation_code)
            ->with('success', 'Table reservation confirmed successfully!');
    }

    public function confirmation($code)
    {
        $reservation = Reservation::where('reservation_code', $code)->with('table')->firstOrFail();
        return view('reservations.confirmation', compact('reservation'));
    }
}
