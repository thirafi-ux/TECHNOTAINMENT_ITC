<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeamResource;
use App\Models\MemberTeam;
use App\Http\Requests\StoreMemberTeamRequest;
use App\Http\Requests\UpdateMemberTeamRequest;
use App\Models\Team;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class AdminMemberTeam extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $id = request('id');

        $team = Team::find($id);

        return view('admin.team.member-create', [
            'team' => new TeamResource($team)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMemberTeamRequest $request)
    {
        try {
            $validated = $request->validated();

            // Handle file upload
            if ($request->hasFile('member_team_identity')) {
                $file = $request->file('member_team_identity');
                $path = $file->store('member-documents', 'public');
                $validated['member_team_identity'] = $path;
            }

            // Create the member
            MemberTeam::create($validated);

            Alert::success('Success', 'Member added successfully');

            return redirect()->back()
                ->with('success', 'Member added successfully');
        } catch (\Exception $e) {
            Log::error('Error adding member: ' . $e->getMessage());

            Alert::error('Error', 'Failed to add member. Please try again.');

            return redirect()->back()
                ->with('error', 'Failed to add member. Please try again.' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MemberTeam $memberTeam)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($member_team_id)
    {
        try {
            $memberTeam = MemberTeam::findOrFail($member_team_id);

            return response()->json([
                'member_team_id' => $memberTeam->member_team_id,
                'member_name' => $memberTeam->member_team_name,
                'member_identity' => $memberTeam->member_team_identity,
                'member_team_role' => $memberTeam->member_team_role,
                'team_id' => $memberTeam->team_id
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching member data: ' . $e->getMessage());
            return response()->json(['error' => 'Member not found'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMemberTeamRequest $request, $member_team_id)
    {
        try {
            $memberTeam = MemberTeam::findOrFail($member_team_id);

            $validated = $request->validated();

            // Map form field names to database field names
            $dataToUpdate = [
                'member_team_name' => $validated['member_name'],
                'member_team_identity' => $validated['member_identity'],
                'member_team_role' => $validated['member_team_role'],
            ];

            $memberTeam->update($dataToUpdate);

            Alert::success('Success', 'Member updated successfully');

            return redirect()->back()
                ->with('success', 'Member updated successfully');
        } catch (\Exception $e) {
            Log::error('Error updating member: ' . $e->getMessage());

            Alert::error('Error', 'Failed to update member. Please try again.');

            return redirect()->back()
                ->with('error', 'Failed to update member. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($member_team_id)
    {
        try {
            $memberTeam = MemberTeam::findOrFail($member_team_id);
            $memberTeam->delete();

            Alert::success('Success', 'Member deleted successfully');

            return redirect()->back()
                ->with('success', 'Member deleted successfully');
        } catch (\Exception $e) {
            Log::error('Error deleting member: ' . $e->getMessage());

            Alert::error('Error', 'Failed to delete member. Please try again.');

            return redirect()->back()
                ->with('error', 'Failed to delete member. Please try again.');
        }
    }
}
