<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Http\Resources\TeamResource;
use App\Models\MemberTeam;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class AdminTeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Team::query();

        $teams = $query
            ->filter(request(['search']))
            ->with(['competition'])
            ->paginate(10)
            ->onEachSide(1);

        return view('admin.team.index', [
            'teams' => TeamResource::collection($teams)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeamRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        $team->load(['members', 'competition']);

        return view('admin.team.show', [
            'team' => new TeamResource($team)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        return view('admin.team.team-edit', [
            'team' => new TeamResource($team)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeamRequest $request, Team $team)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        try {
            // Delete the associated image file if it exists
            if ($team->team_logo && Storage::disk('public')->exists($team->team_logo)) {
                Storage::disk('public')->delete($team->team_logo);
            }

            // Delete the team
            $team->delete();

            // Sweet alert
            Alert::success('Success', 'Team deleted successfully.');

            // Redirect with success message
            return redirect()->route('teams.index')
                ->with('success', 'Team deleted successfully.');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error deleting team: ' . $e->getMessage());

            // Sweet alert
            Alert::error('Error', 'Failed to delete team. Please try again.' . $e->getMessage());

            // Redirect with error message
            return redirect()->route('teams.index')
                ->with('error', 'Failed to delete team. Please try again.' . $e->getMessage());
        }
    }
}
