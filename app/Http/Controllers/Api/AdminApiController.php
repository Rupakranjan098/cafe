<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminApiController extends Controller
{
    /**
     * Guard: Ensure user is admin or staff.
     */
    protected function authorizeStaffOrAdmin(Request $request)
    {
        $user = $request->user();
        if (!$user || (!$user->isAdmin() && !$user->isStaff())) {
            abort(403, 'Unauthorized. Staff or Admin role required.');
        }
    }

    /**
     * Admin overview statistics.
     */
    public function dashboard(Request $request): JsonResponse
    {
        $this->authorizeStaffOrAdmin($request);

        $totalRevenue = (float) Order::where('order_status', 'delivered')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalReservations = Reservation::count();
        $pendingReservations = Reservation::where('status', 'pending')->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_revenue' => $totalRevenue,
                'total_orders' => $totalOrders,
                'pending_orders' => $pendingOrders,
                'total_customers' => $totalCustomers,
                'total_reservations' => $totalReservations,
                'pending_reservations' => $pendingReservations,
            ]
        ]);
    }

    /**
     * Admin orders list with status filter.
     */
    public function orders(Request $request): JsonResponse
    {
        $this->authorizeStaffOrAdmin($request);

        $query = Order::with(['items.product:id,name', 'user:id,name,email']);

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        $orders = $query->latest()->paginate(20);

        return response()->json([
            'status' => 'success',
            'data' => $orders->items(),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'total' => $orders->total(),
            ]
        ]);
    }

    /**
     * Update order status with audit log tracking.
     */
    public function updateOrderStatus(Request $request, int $id): JsonResponse
    {
        $this->authorizeStaffOrAdmin($request);

        $validator = Validator::make($request->all(), [
            'status' => ['required', 'in:pending,confirmed,preparing,ready,out_for_delivery,delivered,cancelled'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $order->status = $request->status;
        $order->save();

        AuditLog::log('order_status_updated', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'old_status' => $oldStatus,
            'new_status' => $order->status,
            'updated_by' => $request->user()->id
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Order {$order->order_number} status updated to {$order->status}."
        ]);
    }

    /**
     * Security audit logs inspection (Admin role only).
     */
    public function auditLogs(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized: Administrator access required.'], 403);
        }

        $logs = AuditLog::with('user:id,name,email')
            ->latest()
            ->paginate(30);

        return response()->json([
            'status' => 'success',
            'data' => $logs->items(),
            'pagination' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'total' => $logs->total(),
            ]
        ]);
    }
}
