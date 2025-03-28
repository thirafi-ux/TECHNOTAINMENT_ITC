<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Timeline;
use App\Http\Requests\StoreTimelineRequest;
use App\Http\Requests\UpdateTimelineRequest;
use App\Http\Resources\CompetitionResource;
use App\Http\Resources\TimelineResource;
use App\Models\Competition;
use Illuminate\Support\Facades\Storage;

class AdminTimelineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Competition::query();

        $competitions = $query->paginate(10)->onEachSide(1);

        return view('admin.timeline.index', [
            'competitions' => CompetitionResource::collection($competitions)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.timeline.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTimelineRequest $request)
    {
        $validated = $request->validated();

        // Handle file upload
        if ($request->hasFile('timeline_logo')) {
            $logoPath = $request->file('timeline_logo')->store('timeline-logos', 'public');
            $validated['timeline_logo'] = $logoPath;
        }

        Timeline::create($validated);

        return redirect()->back()->with('success', 'Timeline added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Competition $competition, $competition_id)
    {
        $competition = Competition::find($competition_id);

        return view('admin.timeline.show', [
            'competition' => new CompetitionResource($competition),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Timeline $timeline)
    {
        return response()->json([
            'id' => $timeline->id,
            'timeline_name' => $timeline->timeline_name,
            'timeline_description' => $timeline->timeline_description,
            'timeline' => $timeline->timeline,
            'timeline_logo' => $timeline->timeline_logo,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTimelineRequest $request, Timeline $timeline)
    {
        $validated = $request->validated();

        // Handle file upload if a new file is provided
        if ($request->hasFile('timeline_logo')) {
            // Delete the old image if it exists
            if ($timeline->timeline_logo && Storage::disk('public')->exists($timeline->timeline_logo)) {
                Storage::disk('public')->delete($timeline->timeline_logo);
            }

            // Store the new image
            $logoPath = $request->file('timeline_logo')->store('timeline-logos', 'public');
            $validated['timeline_logo'] = $logoPath;
        }

        $timeline->update($validated);

        return redirect()->back()->with('success', 'Timeline updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Timeline $timeline)
    {
        // Delete the associated image file if it exists
        if ($timeline->timeline_logo && Storage::disk('public')->exists($timeline->timeline_logo)) {
            Storage::disk('public')->delete($timeline->timeline_logo);
        }

        $timeline->delete();

        return redirect()->back()->with('success', 'Timeline deleted successfully.');
    }
}
