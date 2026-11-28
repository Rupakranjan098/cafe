<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['table', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('reservation_date', $request->date);
        }

        $reservations = $query->latest()->paginate(15)->withQueryString();
        $tables = Table::all();

        return view('admin.reservations.index', compact('reservations', 'tables'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,rejected,completed,cancelled',
            'table_id' => 'nullable|exists:tables,id',
            'admin_notes' => 'nullable|string',
        ]);

        $reservation->update($request->only('status', 'table_id', 'admin_notes'));

        return back()->with('success', 'Reservation updated successfully!');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return back()->with('success', 'Reservation removed.');
    }
}
