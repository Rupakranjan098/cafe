<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Reservation;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ReservationApiController extends Controller
{
    /**
     * Check table availability for a given date and time.
     */
    public function check(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $requestedTime = Carbon::createFromFormat('H:i', $request->time);
        $windowStart = $requestedTime->copy()->subHours(2)->format('H:i:s');
        $windowEnd = $requestedTime->copy()->addHours(2)->format('H:i:s');

        // Find tables already booked in this 2-hour window
        $bookedTableIds = Reservation::where('reservation_date', $request->date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereBetween('reservation_time', [$windowStart, $windowEnd])
            ->pluck('table_id')
            ->filter();

        $availableTablesCount = Table::where('is_active', true)
            ->where('capacity', '>=', $request->guests)
            ->whereNotIn('id', $bookedTableIds)
            ->count();

        return response()->json([
            'status' => 'success',
            'available' => $availableTablesCount > 0,
            'available_tables' => $availableTablesCount,
            'message' => $availableTablesCount > 0 ? "Tables are available for {$request->guests} guests." : "No tables available for this time slot."
        ]);
    }

    /**
     * Book a table.
     */
    public function book(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'special_requests' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        // Check for double booking
        $requestedTime = Carbon::parse($request->reservation_time);
        $windowStart = $requestedTime->copy()->subHours(2)->format('H:i:s');
        $windowEnd = $requestedTime->copy()->addHours(2)->format('H:i:s');

        $bookedTableIds = Reservation::where('reservation_date', $request->reservation_date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereBetween('reservation_time', [$windowStart, $windowEnd])
            ->pluck('table_id')
            ->filter();

        $assignedTable = Table::where('is_active', true)
            ->where('capacity', '>=', $request->guest_count)
            ->whereNotIn('id', $bookedTableIds)
            ->orderBy('capacity')
            ->first();

        $code = 'RES-' . strtoupper(Str::random(6));

        $reservation = Reservation::create([
            'user_id' => $user ? $user->id : null,
            'table_id' => $assignedTable ? $assignedTable->id : null,
            'booking_code' => $code,
            'customer_name' => strip_tags($request->customer_name),
            'customer_email' => strtolower(trim($request->customer_email)),
            'customer_phone' => preg_replace('/[^0-9+\-() ]/', '', $request->customer_phone),
            'reservation_date' => $request->reservation_date,
            'reservation_time' => $request->reservation_time,
            'guest_count' => $request->guest_count,
            'special_requests' => strip_tags($request->special_requests ?? ''),
            'status' => 'confirmed',
        ]);

        AuditLog::log('api_reservation_booked', [
            'booking_code' => $code,
            'user_id' => $user ? $user->id : null,
            'guests' => $request->guest_count,
            'date' => $request->reservation_date
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Table reservation confirmed successfully!',
            'data' => [
                'booking_code' => $reservation->booking_code,
                'reservation_date' => $reservation->reservation_date,
                'reservation_time' => $reservation->reservation_time,
                'guest_count' => $reservation->guest_count,
                'status' => $reservation->status,
                'table_number' => $assignedTable ? $assignedTable->table_number : 'Assigned upon arrival',
            ]
        ], 201);
    }

    /**
     * List user's reservations (Object Ownership).
     */
    public function myReservations(Request $request): JsonResponse
    {
        $user = $request->user();

        $reservations = Reservation::where('user_id', $user->id)
            ->with('table:id,table_number,capacity')
            ->latest('reservation_date')
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $reservations->items(),
            'pagination' => [
                'current_page' => $reservations->currentPage(),
                'last_page' => $reservations->lastPage(),
                'total' => $reservations->total(),
            ]
        ]);
    }

    /**
     * Cancel a reservation with Object Ownership Check.
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $reservation = Reservation::findOrFail($id);

        // Object ownership check
        if ($reservation->user_id !== $user->id && !$user->isAdmin()) {
            AuditLog::log('unauthorized_reservation_cancel_attempt', [
                'user_id' => $user->id,
                'reservation_id' => $id,
                'ip' => $request->ip()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden: You do not own this reservation.'
            ], 403);
        }

        $reservation->update(['status' => 'cancelled']);

        AuditLog::log('api_reservation_cancelled', [
            'reservation_id' => $id,
            'user_id' => $user->id
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Reservation cancelled successfully.'
        ]);
    }
}
