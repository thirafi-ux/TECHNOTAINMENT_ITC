<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\MediaPartner;
use Illuminate\Http\Request;
use App\Http\Resources\CompetitionResource;
use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Sponsor;

class GuestController extends Controller
{
    /**
     * view index of web
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $mediaPartners = MediaPartner::all();
        $sponsors = Sponsor::all();
        return view('guest.index', [
            'mediaPartners' => $mediaPartners,
            'sponsors' => $sponsors,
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
