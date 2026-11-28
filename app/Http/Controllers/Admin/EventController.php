<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('event_date', 'asc')->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'location' => 'required|string',
            'image_path' => 'nullable|string',
            'entry_fee' => 'nullable|numeric|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(3);
        $validated['is_active'] = $request->has('is_active');

        Event::create($validated);

        return back()->with('success', 'Event published successfully!');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return back()->with('success', 'Event removed.');
    }
}
