<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberTeam;
use App\Http\Requests\StoreMemberTeamRequest;
use App\Http\Requests\UpdateMemberTeamRequest;
use App\Http\Resources\MemberTeamResource;

class AdminMemberTeam extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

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
    public function store(StoreMemberTeamRequest $request)
    {
        //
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
    public function edit(MemberTeam $memberTeam)
    {
        // $memberTeam = $memberTeam::where('team_id', $memberTeam->team_id)->get();

        dd($memberTeam);
        
        // return view('admin.team.member-edit', [
        //     'member' => MemberTeamResource::collection($memberTeam)
        // ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMemberTeamRequest $request, MemberTeam $memberTeam)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MemberTeam $memberTeam)
    {
        //
    }
}
