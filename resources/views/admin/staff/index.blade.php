@extends('layouts.admin')

@section('title', 'Staff Management | Coffee Haven Admin')
@section('page_title', 'Baristas & Administrative Staff')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Add Staff Account (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-lg text-gray-900 pb-2 border-b border-gray-100">Add Staff Account</h3>

            <form action="{{ route('admin.staff.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Leo Barista" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Email Address *</label>
                    <input type="email" name="email" required placeholder="leo@cafe.com" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" name="phone" placeholder="+1 (555) 000-0000" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">System Role *</label>
                    <select name="role" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none">
                        <option value="staff">Staff / Barista (Orders & Menu Access)</option>
                        <option value="admin">Administrator (Full Access)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Initial Password *</label>
                    <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <button type="submit" class="w-full bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs py-3 rounded-xl transition shadow">
                    Create Staff Member
                </button>
            </form>
        </div>

        <!-- Staff List (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h4 class="font-serif font-bold text-base text-gray-900">Active Staff Roster</h4>
                <span class="text-xs text-gray-500">{{ $staffMembers->count() }} accounts</span>
            </div>

            <table class="w-full text-left text-xs text-gray-700">
                <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="py-3 px-4">Staff Member</th>
                        <th class="py-3 px-4">Contact</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Access Toggle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($staffMembers as $sm)
                    <tr class="hover:bg-cream-50/50 transition">
                        <td class="py-3 px-4">
                            <span class="font-bold text-gray-900 block">{{ $sm->name }}</span>
                            <span class="text-[10px] text-gray-500">{{ $sm->email }}</span>
                        </td>
                        <td class="py-3 px-4 text-gray-700">
                            {{ $sm->phone ?? '—' }}
                        </td>
                        <td class="py-3 px-4">
                            <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ $sm->role === 'admin' ? 'bg-coffee-900 text-cream-100' : 'bg-amber-100 text-amber-800' }}">
                                {{ $sm->role }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $sm->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $sm->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            @if($sm->id !== auth()->id())
                            <form action="{{ route('admin.staff.toggle', $sm->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $sm->is_active ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                    {{ $sm->is_active ? 'Deactivate' : 'Enable' }}
                                </button>
                            </form>
                            @else
                            <span class="text-[10px] text-gray-400 italic">Current Session</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
