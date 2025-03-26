<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaPartner;
use App\Http\Requests\StoreMediaPartnerRequest;
use App\Http\Requests\UpdateMediaPartnerRequest;
use App\Http\Resources\MediaPartnerResource;

class AdminMediaPartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = MediaPartner::query();

        $mediaPartners = $query->paginate(10)->onEachSide(1);

        return view('admin.mediapart.index', [
            'mediaPartners' => MediaPartnerResource::collection($mediaPartners)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mediapart.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMediaPartnerRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(MediaPartner $mediaPartner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MediaPartner $mediaPartner)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMediaPartnerRequest $request, MediaPartner $mediaPartner)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MediaPartner $mediaPartner)
    {
        //
    }
}
