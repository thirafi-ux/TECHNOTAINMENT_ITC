<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Sponsor;
use App\Models\Competition;
use App\Models\Announcement;
use App\Models\MediaPartner;
use Illuminate\Http\Request;
use App\Http\Resources\CompetitionResource;
use App\Http\Requests\StoreRegistrationRequest;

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
        //
    }
}
