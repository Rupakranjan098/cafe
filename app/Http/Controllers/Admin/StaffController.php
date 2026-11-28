<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    public function index()
    {
        $staffMembers = User::whereIn('role', ['admin', 'staff'])->latest()->get();
        return view('admin.staff.index', compact('staffMembers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string',
            'role' => 'required|in:admin,staff',
            'password' => ['required', Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = true;

        User::create($validated);

        return back()->with('success', 'Staff account created successfully!');
    }

    public function toggleStatus(User $staff)
    {
        if ($staff->id === auth()->id()) {
            return back()->with('error', 'You cannot disable your own active administrator account.');
        }

        $staff->is_active = !$staff->is_active;
        $staff->save();

        return back()->with('success', 'Staff status updated.');
    }
}
