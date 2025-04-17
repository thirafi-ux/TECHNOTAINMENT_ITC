<?php

namespace App\Http\Controllers\Admin;

use App\Models\Announcement;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Announcement\StoreAnnouncementRequest;
use App\Http\Requests\Admin\Announcement\UpdateAnnouncementRequest;
use App\Http\Resources\CompetitionResource;
use App\Models\Competition;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class AdminAnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Competition::query();

        $competitions = $query
            ->filter(request(['search', 'event', 'status', 'type']))
            ->paginate(10)
            ->onEachSide(1);

        return view('admin.announcement.index', [
            'competitions' => CompetitionResource::collection($competitions)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $competition_id = request('competition_id');

        return view('admin.announcement.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAnnouncementRequest $request)
    {
        try {
            $validated = $request->validated();

            Announcement::create($validated);

            Alert::success('Success', 'Announcement created successfully');

            return redirect()->route('announcements.index')->with('success', 'Announcement created successfully');
        } catch (\Exception $e) {
            Log::error("Error creating announcement: " . $e->getMessage());

            Alert::error('Error', 'Something went wrong, please try again');

            return redirect()->back()->with('error', 'Something went wrong, please try again');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Competition $competition, $competition_id)
    {
        $competition = Competition::with(['announcements'])->find($competition_id);

        return view('admin.announcement.show', [
            'competition' => new CompetitionResource($competition),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Announcement $announcement)
    {
        return view('admin.announcement.edit', [
            'announcement' => $announcement
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAnnouncementRequest $request, Announcement $announcement)
    {
        try {
            $validated = $request->validated();

            $announcement->update($validated);

            Alert::success('Success', 'Announcement updated successfully');

            return redirect()->route('announcements.index')->with('success', 'Announcement updated successfully');
        } catch (\Exception $e) {
            Log::error("Error updating announcement: " . $e->getMessage());

            Alert::error('Error', 'Something went wrong, please try again');

            return redirect()->back()->with('error', 'Something went wrong, please try again');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Announcement $announcement)
    {
        try {
            $announcement->delete();

            Alert::success('Success', 'Announcement deleted successfully');

            return redirect()->route('announcements.index')->with('success', 'Announcement deleted successfully');
        } catch (\Exception $e) {
            Log::error('Error deleting announcement: ' . $e->getMessage());

            Alert::error('Error', 'Something went wrong, please try again');

            return redirect()->back()->with('error', 'Something went wrong, please try again');
        }
    }
}
