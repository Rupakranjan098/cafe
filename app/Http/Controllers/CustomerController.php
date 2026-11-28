<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CustomerController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        $recentOrders = Order::where('user_id', $user->id)->latest()->take(5)->get();
        $recentReservations = Reservation::where('user_id', $user->id)->latest()->take(5)->get();
        $wishlistCount = Wishlist::where('user_id', $user->id)->count();
        $address = Address::where('user_id', $user->id)->first();

        return view('customer.profile', compact('user', 'recentOrders', 'recentReservations', 'wishlistCount', 'address'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = '/storage/' . $path;
        }

        $user->update($validated);

        if ($request->filled('address')) {
            Address::updateOrCreate(
                ['user_id' => $user->id, 'title' => 'Home'],
                [
                    'address_line1' => $request->address,
                    'city' => 'Metropolis',
                    'is_default' => true,
                ]
            );
        }

        return back()->with('success', 'Your profile has been updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Your password has been changed successfully.');
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.product', 'payment'])
            ->latest()
            ->paginate(10);

        return view('customer.orders', compact('orders'));
    }

    public function myReservations()
    {
        $reservations = Reservation::where('user_id', Auth::id())
            ->with('table')
            ->latest()
            ->paginate(10);

        return view('customer.reservations', compact('reservations'));
    }

    public function cancelReservation($id)
    {
        $reservation = Reservation::where('user_id', Auth::id())->findOrFail($id);

        if (in_array($reservation->status, ['completed', 'cancelled', 'rejected'])) {
            return back()->with('error', 'This reservation cannot be cancelled.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Your reservation #' . $reservation->reservation_code . ' has been cancelled.');
    }

    public function wishlist()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with('product.category')
            ->latest()
            ->paginate(12);

        return view('customer.wishlist', compact('wishlists'));
    }

    public function toggleWishlist(Request $request, $productId)
    {
        if (!Auth::check()) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'auth_required', 'message' => 'Please login to save to your wishlist'], 401);
            }
            return redirect()->route('login')->with('info', 'Please sign in to add items to your wishlist.');
        }

        $existing = Wishlist::where('user_id', Auth::id())->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();
            $action = 'removed';
            $message = 'Product removed from your wishlist.';
        } else {
            Wishlist::create(['user_id' => Auth::id(), 'product_id' => $productId]);
            $action = 'added';
            $message = 'Product added to your wishlist!';
        }

        if ($request->wantsJson()) {
            $count = Wishlist::where('user_id', Auth::id())->count();
            return response()->json(['status' => 'success', 'action' => $action, 'message' => $message, 'count' => $count]);
        }

        return back()->with('success', $message);
    }

    public function submitReview(Request $request)
    {
        $request->validate([
            'product_id' => ['nullable', 'exists:products,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'title' => $request->title,
            'comment' => $request->comment,
            'is_approved' => true,
        ]);

        return back()->with('success', 'Thank you! Your review has been submitted.');
    }
}
