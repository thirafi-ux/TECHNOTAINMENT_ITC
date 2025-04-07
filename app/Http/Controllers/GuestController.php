<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Http\Resources\CompetitionResource;
use App\Models\Competition;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    /**
     * view index of web
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        return view('guest.index');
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
