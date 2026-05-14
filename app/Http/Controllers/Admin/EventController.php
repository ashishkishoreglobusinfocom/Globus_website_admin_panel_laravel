<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }
	
	public function index()
    {
        $this->checkAccess('view-events');
        $events = Event::with('createdBy', 'updatedBy')
                       ->withCount('images')
                       ->latest()->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $this->checkAccess('create-events');
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-events');

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Event::create([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => 'active',
            'created_by'  => auth()->id(),
            'updated_by'  => auth()->id(),
        ]);

        return redirect()->route('admin.events.index')
                         ->with('success', 'Event created successfully!');
    }

    public function edit(Event $event)
    {
        $this->checkAccess('edit-events');
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $this->checkAccess('edit-events');

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $event->update([
            'name'        => $request->name,
            'description' => $request->description,
            'updated_by'  => auth()->id(),
        ]);

        return redirect()->route('admin.events.index')
                         ->with('success', 'Event updated successfully!');
    }

    public function toggleStatus(Event $event)
    {
        $this->checkAccess('edit-events');
        $event->update([
            'status'     => $event->status === 'active' ? 'inactive' : 'active',
            'updated_by' => auth()->id(),
        ]);
        return back()->with('success', 'Event status updated successfully!');
    }

    public function destroy(Event $event)
    {
        $this->checkAccess('delete-events');
        $event->delete();
        return back()->with('success', 'Event deleted successfully!');
    }
}
