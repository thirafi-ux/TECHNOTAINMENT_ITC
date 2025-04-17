<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Sponsor;
use App\Models\Competition;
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
        return view('guest.index', [
            'mediaPartners' => $mediaPartners,
            'sponsors' => $sponsors,
            'event' => $event,
            // 'competitions' => $competitions,
            'esports' => $esports,
            'nonesports' => $nonesports,
        ]);
    }

    /**
     * Summary of competition
     * @param \App\Models\Competition $competition
     * @return \Illuminate\Contracts\View\View
     */
    public function competition(Competition $competition)
    {
        return view('guest.competition', [
            'competition' => new CompetitionResource($competition)
        ]);
    }

    /**
     * Summary of registration
     * @param \App\Models\Competition $competition
     * @return \Illuminate\Contracts\View\View
     */
    public function registration(Competition $competition)
    {
        return view('guest.registration', [
            'competition' => new CompetitionResource($competition)
        ]);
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
