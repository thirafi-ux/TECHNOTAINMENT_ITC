<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Event;
use App\Models\Sponsor;
use App\Models\Competition;
use Illuminate\Support\Arr;
use App\Models\Announcement;
use App\Models\MediaPartner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\CompetitionResource;
use App\Http\Requests\StoreRegistrationRequest;
use App\Http\Requests\Admin\MemberTeam\StoreMemberTeamRequest;

class GuestController extends Controller
{
    /**
     * view index of web
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $event = Event::where('event_status', 'active')->first();
        if($event) {
            $mediaPartners = MediaPartner::where('event_id', $event->event_id)->get();
            $sponsors = Sponsor::where('event_id', $event->event_id)->get();
            $esports = Competition::where('event_id', $event->event_id)
                ->where('competition_status', 'active')
                ->where('competition_type', 'E-Sports')
                ->with(['achievements'])
                ->get();
            $nonesports = Competition::where('event_id', $event->event_id)
                ->where('competition_status', 'active')
                ->where('competition_type', 'Non-E-Sports')
                ->with(['achievements'])
                ->get();
            $announcement = Announcement::
                whereHas('competition.event', function($query) {
                        $query->where('event_status', 'active');
                    }
                )->with('competition')
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();
            $data = [
                'event' => $event,
                'mediaPartners' => $mediaPartners,
                'sponsors' => $sponsors,
                'esports' => $esports,
                'nonesports' => $nonesports,
                'announcement' => $announcement
            ];
        } else {
            $data = [
                'event' => null,
                'mediaPartners' => null,
                'sponsors' => null,
                'esports' => null,
                'nonesports' => null,
            ];
        }
        return view('guest.index', $data);
    }

    /**
     * Summary of competition
     * @param \App\Models\Competition $competition
     * @return \Illuminate\Contracts\View\View
     */
    public function competition(Competition $competition)
    {
        // get competition's slug
        $slug = $competition->slug;

        // get event where slug right on url
        $event = Event::where('event_status', 'active')
            ->whereHas('competitions', function($query) use ($slug) {
                $query->where('slug', $slug);
            })->first();
        // if event is not active
        if(!$event) {
            abort('404');
        }

        $competitionData = Competition::with([
            'achievements',
            'timelines',
            'announcements',
        ]);

        return view('guest.competition', [
            'competition' => new CompetitionResource($competition),
        ]);
    }

    /**
     * Summary of registration
     * @param \App\Models\Competition $competition
     * @return \Illuminate\Contracts\View\View
     */
    public function registration(Competition $competition)
    {
        $event = Event::where('event_status', 'active')->first();

        if($competition->competition_status == 'nonactive') {
            abort('404');
        }

        $data = [
            'competition' => new CompetitionResource($competition),
            'event' => $event,
        ];
        if($competition->slug == 'Ia1Dh6sZdQ') {
            return view('guest.mobilelegend', $data);
        } elseif($competition->slug == 'dZ4AnskCXj') {
            return view('guest.pes', $data);
        } elseif($competition->slug == '7lTI2n5EDK') {
            return view('guest.uiux', $data);
        } elseif($competition->slug == 'I5njJtbe5J') {
            return view('guest.webdesign', $data);
        } else {
            abort('404');
        }
    }

    /**
     * Store Registration Competition for Guest
     * @param \App\Http\Requests\StoreRegistrationRequest $request
     * @return void
     */
    public function registrationStore(StoreRegistrationRequest $request)
    {
        try{
            // take competition id
            $competition = Competition::where('slug', $request->slug)->first();

            // set team data to store
            $memberNames = $request->member_team_name;
            $memberIdentities = $request->member_team_identity;
            $members = [];
            $validated = $request->validated();
            unset($validated['member_team_name']);
            unset($validated['member_team_identity']);
            
            $validated['competition_id'] = $competition->competition_id;

            for($i = 0; $i < count($memberNames) - 1; $i++) {

                // rules
                $rules = [
                    'member_team_name' => 'string|max:255',
                    'member_team_identity' => 'string',
                    'member_team_role' => 'in:Leader,Member,Backup',
                    // 'team_id' => 'required|exists:teams,team_id',
                ];

                $temp = [
                    'member_team_name' => $memberNames[$i],
                    'member_team_identity' => $memberIdentities[$i],
                ];
                $isValidMember = false;
                if($i == 0) {
                    $temp['member_team_role'] = 'Leader';
                    $isValidMember = Validator::make($temp, $rules);
                }elseif($i == count($memberNames) - 1) {
                    $isValidMember = Validator::make($temp, $rules);
                    $temp['member_team_role'] = 'Member';
                } else {
                    $temp['member_team_role'] = 'Backup';
                }
                if($isValidMember) {
                    $members[] = $temp;
                } else {
                    return back()->withError($isValidMember)->withInput();
                }
            }

            dd($members);

            // try to create team
            $teamCreate = Team::create($validated);
            $lastTeamId = $teamCreate->team_id;

            for($i = 0; $i < $memberNames; $i++) {
                
            }
            
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error updating achievement: ' . $e->getMessage());
            throw $e;
            // // Sweet alert
            // Alert::error('Error', 'Error updating achievement, please try again.' . $e->getMessage());

            // Redirect with error message
            // dd($e);
        }
    }
}
