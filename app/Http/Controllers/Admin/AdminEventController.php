<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminEventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Event::query();

        $events = $query->paginate(10);

        return view('admin.event.index', [
            'events' => EventResource::collection($events)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.event.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventRequest $request)
    {
        // Validate the request
        $validated = $request->validated();

        // Handle file upload
        if ($request->hasFile('event_logo')) {
            $logoPath = $request->file('event_logo')->store('event-logos', 'public');
            $validated['event_logo'] = $logoPath;
        }

        // Create the event
        $event = Event::create($validated);

        // Redirect with success message
        return redirect()->route('events.index')
            ->with('success', 'Event created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return view('admin.event.edit', [
            'event' => new EventResource($event)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        $validated = $request->validated();

        // Handle file upload if a new file is provided
        if ($request->hasFile('event_logo')) {
            // Delete the old image if it exists
            if ($event->event_logo && Storage::disk('public')->exists($event->event_logo)) {
                Storage::disk('public')->delete($event->event_logo);
            }

            // Store the new image
            $logoPath = $request->file('event_logo')->store('event-logos', 'public');
            $validated['event_logo'] = $logoPath;
        } else {
            // If no new file is uploaded, keep the existing one
            unset($validated['event_logo']);
        }

        // Update the event
        $event->update($validated);

        // Redirect with success message
        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        try {
            // Delete the associated image file if it exists
            if ($event->event_logo && Storage::disk('public')->exists($event->event_logo)) {
                Storage::disk('public')->delete($event->event_logo);
            }

            // Delete the event
            $event->delete();

            // Redirect with success message
            return redirect()->route('events.index')
                ->with('success', 'Event deleted successfully.');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error deleting event: ' . $e->getMessage());

            // Redirect with error message
            return redirect()->route('events.index')
                ->with('error', 'Failed to delete event. Please try again.');
        }
    }
}
