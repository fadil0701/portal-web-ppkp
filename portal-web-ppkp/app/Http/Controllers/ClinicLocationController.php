<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClinicLocation;

class ClinicLocationController extends Controller
{
    public function index()
    {
        $locations = ClinicLocation::active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
            
        $cities = ClinicLocation::active()
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');
            
        return view('clinic-locations.index', compact('locations', 'cities'));
    }

    public function show(ClinicLocation $clinicLocation)
    {
        return view('clinic-locations.show', compact('clinicLocation'));
    }

    public function search(Request $request)
    {
        $query = ClinicLocation::active();

        if ($request->filled('city')) {
            $query->byCity($request->city);
        }

        if ($request->filled('district')) {
            $query->byDistrict($request->district);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%");
            });
        }

        $locations = $query->orderBy('sort_order')->orderBy('name')->get();
        $cities = ClinicLocation::active()->select('city')->distinct()->orderBy('city')->pluck('city');

        return view('clinic-locations.index', compact('locations', 'cities'));
    }

    public function nearest(Request $request)
    {
        $latitude = $request->latitude;
        $longitude = $request->longitude;

        if (!$latitude || !$longitude) {
            return redirect()->route('clinic-locations.index')
                ->with('error', 'Lokasi tidak ditemukan. Silakan aktifkan GPS.');
        }

        $locations = ClinicLocation::active()->get()->map(function($location) use ($latitude, $longitude) {
            $distance = $this->calculateDistance($latitude, $longitude, $location->latitude, $location->longitude);
            $location->distance = $distance;
            return $location;
        })->sortBy('distance');

        $cities = ClinicLocation::active()->select('city')->distinct()->orderBy('city')->pluck('city');

        return view('clinic-locations.index', compact('locations', 'cities'));
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }
}
