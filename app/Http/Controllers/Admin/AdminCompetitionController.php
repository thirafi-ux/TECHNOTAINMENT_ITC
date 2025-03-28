<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Competition;
use App\Http\Requests\StoreCompetitionRequest;
use App\Http\Requests\UpdateCompetitionRequest;
use App\Http\Resources\CompetitionResource;
use App\Models\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminCompetitionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Competition::query();

        $competitions = $query->paginate(10)->onEachSide(1);

        return view('admin.competition.index', [
            'competitions' => CompetitionResource::collection($competitions)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $query = Event::query();

        $events = $query->select(['event_id', 'event_name'])->get();

        return view('admin.competition.create', [
            'events' => EventResource::collection($events),
            'error' => null
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompetitionRequest $request)
    {
        try {
            $validated = $request->validated();

            $validated['slug'] = Hash::make($validated['competition_name']);

            if ($request->hasFile('competition_logo')) {
                $logoPath = $request->file('competition_logo')->store('competition-logos', 'public');
                $validated['competition_logo'] = $logoPath;
            }

            $competition = Competition::create($validated);

            return redirect()->route('competitions.index')
                ->with('success', 'Competition created successfully.');;
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error creating competition: ' . $e->getMessage());

            return redirect()->route('competitions.create')
                ->with('error', 'Failed to delete Competition. Please try again. ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Competition $competition)
    {
        $query = Event::query();

        $events = $query->select(['event_id', 'event_name'])->get();

        return view('admin.competition.edit', [
            'competition' => new CompetitionResource($competition),
            'events' => EventResource::collection($events)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Competition $competition)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompetitionRequest $request, Competition $competition)
    {
        $validated = $request->validated();

        if ($request->hasFile('competition_logo')) {

            if ($competition->competition_logo && Storage::disk('public')->exists($competition->competition_logo)) {
                Storage::disk('public')->delete($competition->competition_logo);
            }

            $logoPath = $request->file('competition_logo')->store('competition-logos', 'public');
            $validated['competition_logo'] = $logoPath;
        } else {

            unset($validated['competition_logo']);
        }

        $competition->update($validated);

        return redirect()->route('competitions.index')
            ->with('success', 'Competition updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Competition $competition)
    {
        try {

            if ($competition->competition_logo && Storage::disk('public')->exists($competition->competition_logo)) {
                Storage::disk('public')->delete($competition->competition_logo);
            }

            $competition->delete();

            return redirect()->route('competitions.index')
                ->with('success', 'Competition deleted successfully.');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error deleting competition: ' . $e->getMessage());

            return redirect()->route('competitions.index')
                ->with('error', 'Failed to delete Competition. Please try again.');
        }
    }
}
