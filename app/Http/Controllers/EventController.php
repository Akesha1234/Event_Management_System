<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    
     
     
    public function index()
    {
        
        $events = Event::latest()->paginate(10);
        return view('events.index', compact('events'));
    }

    
    public function create()
    {
        return view('events.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:120',
            'description' => 'nullable|string|max:1000',
            'location'    => 'required|string|max:120',
            'start_at'    => 'required|date',
            'end_at'      => 'required|date|after:start_at',
            'capacity'    => 'nullable|integer|min:1|max:100000',
            'status'      => 'required|in:draft,published,cancelled',
        ]);

       
        Event::create($validated);

        return redirect()
            ->route('events.index')
            ->with('success', 'Event created successfully');
    }

    
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

   
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:120',
            'description' => 'nullable|string|max:1000',
            'location'    => 'required|string|max:120',
            'start_at'    => 'required|date',
            'end_at'      => 'required|date|after:start_at',
            'capacity'    => 'nullable|integer|min:1|max:100000',
            'status'      => 'required|in:draft,published,cancelled',
        ]);

        $event->update($validated);

        return redirect()
            ->route('events.index')
            ->with('success', 'Event updated successfully');
    }

    
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Event deleted successfully');
    }
}
