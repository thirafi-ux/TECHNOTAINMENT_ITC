<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Http\Requests\StoreAchievementRequest;
use App\Http\Requests\UpdateAchievementRequest;
use App\Http\Resources\AchievementResource;
use App\Http\Resources\CompetitionResource;
use App\Models\Competition;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class AdminAchievementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Competition::query();

        if (request('search')) {
            $query
                ->where(
                    'competition_name',
                    'like',
                    '%' . request('search') . '%'
                )
                ->orWhereRelation(
                    'achievements',
                    'achievement_price',
                    'like',
                    '%' . request('search') . '%'
                );
        }

        $competitions = $query->with('achievements')->paginate(10)->onEachSide(1);

        return view('admin.achievement.index', [
            'competitions' => CompetitionResource::collection($competitions)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.achievement.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAchievementRequest $request)
    {
        try {
            $validated = $request->validated();

            if ($request->hasFile('achievement_logo')) {
                $logoPath = $request->file('achievement_logo')->store('achievement-logos', 'public');
                $validated['achievement_logo'] = $logoPath;
            }

            Achievement::create($validated);

            return redirect()->back()->with('success', 'Achievement created successfully.');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error creating achievement: ' . $e->getMessage());

            Alert::error('Error', 'Failed to create achievement. Please try again.' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to create achievement. Please try again.' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Competition $competition, $competition_id)
    {
        $competition = Competition::with('achievements')->find($competition_id);

        return view('admin.achievement.show', [
            'competition' => new CompetitionResource($competition),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Achievement $achievement)
    {
        return response()->json([
            'achievement_id' => $achievement->achievement_id,
            'achievement_name' => $achievement->achievement_name,
            'achievement_logo' => $achievement->achievement_logo,
            'achievement_price' => $achievement->achievement_price,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAchievementRequest $request, Achievement $achievement)
    {

        $validated = $request->validated();

        // Handle file upload if a new file is provided
        if ($request->hasFile('achievement_logo')) {
            // Delete the old image if it exists
            if ($achievement->achievement_logo && Storage::disk('public')->exists($achievement->achievement_logo)) {
                Storage::disk('public')->delete($achievement->achievement_logo);
            }

            // Store the new image
            $logoPath = $request->file('achievement_logo')->store('achievement-logos', 'public');
            $validated['achievement_logo'] = $logoPath;
        } else {
            unset($validated['achievement_logo']);
        }

        $achievement->update($validated);

        return redirect()->route('achievements.show')
            ->with('success', 'Achievement updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Achievement $achievement)
    {
        // Delete the associated image file if it exists
        if ($achievement->achievement_logo && Storage::disk('public')->exists($achievement->achievement_logo)) {
            Storage::disk('public')->delete($achievement->achievement_logo);
        }

        $achievement->delete();

        return redirect()->back()->with('success', 'Achievement deleted successfully.');
    }
}
