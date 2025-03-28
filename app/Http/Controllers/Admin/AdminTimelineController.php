<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Timeline;
use App\Http\Requests\StoreTimelineRequest;
use App\Http\Requests\UpdateTimelineRequest;
use App\Http\Resources\CompetitionResource;
use App\Models\Competition;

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

        Timeline::create($validated);

        return redirect()->back()->with('success', 'Timeline added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Competition $competition, $competition_id)
    {
        $competition = Competition::with(['timelines', 'event'])->find($competition_id);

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
            'timeline_id' => $timeline->timeline_id,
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

        $timeline->update($validated);

        return redirect()->back()->with('success', 'Timeline updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Timeline $timeline)
    {
        $timeline->delete();

        return redirect()->back()->with('success', 'Timeline deleted successfully.');
    }
}
