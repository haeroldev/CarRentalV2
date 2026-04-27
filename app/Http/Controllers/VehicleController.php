<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the vehicles.
     */
    public function index()
    {
        $vehicles = Vehicle::paginate(5);
        return view('screens.Vehicles', compact('vehicles'));
    }

    /**
     * Store a newly created vehicle in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'registration_number' => 'required|string|unique:vehicles,registration_number',
            'license_plate' => 'required|string|unique:vehicles,license_plate',
            'vehicle_type' => 'required|in:sedan,suv,truck,luxury,van,compact',
            'fuel_type' => 'required|in:petrol,diesel,hybrid,electric',
            'transmission' => 'required|in:manual,automatic',
            'seats' => 'required|integer|min:1|max:9',
            'price_per_day' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:255',
            'vin' => 'nullable|string|max:255',
            'mileage' => 'required|integer|min:0',
            'status' => 'required|in:available,rented,maintenance,retired',
        ]);

        Vehicle::create($validated);

        return redirect()->route('vehicles')->with('success', 'Vehicle added successfully!');
    }

    /**
     * Update the specified vehicle in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'registration_number' => 'required|string|unique:vehicles,registration_number,' . $vehicle->id,
            'license_plate' => 'required|string|unique:vehicles,license_plate,' . $vehicle->id,
            'vehicle_type' => 'required|in:sedan,suv,truck,luxury,van,compact',
            'fuel_type' => 'required|in:petrol,diesel,hybrid,electric',
            'transmission' => 'required|in:manual,automatic',
            'seats' => 'required|integer|min:1|max:9',
            'price_per_day' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:255',
            'vin' => 'nullable|string|max:255',
            'mileage' => 'required|integer|min:0',
            'status' => 'required|in:available,rented,maintenance,retired',
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicles')->with('success', 'Vehicle updated successfully!');
    }

    /**
     * Remove the specified vehicle from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('vehicles')->with('success', 'Vehicle deleted successfully!');
    }
}
