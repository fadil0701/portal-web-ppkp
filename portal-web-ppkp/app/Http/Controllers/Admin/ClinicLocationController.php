<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ClinicLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = ClinicLocation::orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10);
        
        return view('admin.clinic-locations.index', compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.clinic-locations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'operating_hours' => 'required|array',
            'services' => 'nullable|array',
            'manager_name' => 'nullable|string|max:255',
            'manager_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $request->sort_order ?? 0;
        
        // Clean up services array - remove empty values
        if (isset($data['services'])) {
            $data['services'] = array_filter($data['services'], function($service) {
                return !empty(trim($service));
            });
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('clinic-locations', 'public');
        }

        ClinicLocation::create($data);

        return redirect()->route('admin.clinic-locations.index')
            ->with('success', 'Lokasi klinik berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClinicLocation $clinicLocation)
    {
        return view('admin.clinic-locations.show', compact('clinicLocation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClinicLocation $clinicLocation)
    {
        return view('admin.clinic-locations.edit', compact('clinicLocation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClinicLocation $clinicLocation)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'operating_hours' => 'required|array',
            'services' => 'nullable|array',
            'manager_name' => 'nullable|string|max:255',
            'manager_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $request->sort_order ?? 0;
        
        // Clean up services array - remove empty values
        if (isset($data['services'])) {
            $data['services'] = array_filter($data['services'], function($service) {
                return !empty(trim($service));
            });
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($clinicLocation->image) {
                Storage::disk('public')->delete($clinicLocation->image);
            }
            $data['image'] = $request->file('image')->store('clinic-locations', 'public');
        }

        $clinicLocation->update($data);

        return redirect()->route('admin.clinic-locations.index')
            ->with('success', 'Lokasi klinik berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClinicLocation $clinicLocation)
    {
        // Delete image if exists
        if ($clinicLocation->image) {
            Storage::disk('public')->delete($clinicLocation->image);
        }

        $clinicLocation->delete();

        return redirect()->route('admin.clinic-locations.index')
            ->with('success', 'Lokasi klinik berhasil dihapus.');
    }
}