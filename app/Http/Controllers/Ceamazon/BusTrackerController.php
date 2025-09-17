<?php

namespace App\Http\Controllers\Ceamazon;

use App\Http\Controllers\Controller;
use App\Models\Location;

class BusTrackerController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('position_time')->get();
        $location = $locations->first(); 

        return view('ceamazon.bus', [
            'locations' => $locations,
            'location' => $location,
        ]);
    }
}
