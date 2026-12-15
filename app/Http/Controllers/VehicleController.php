<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::orderBy('vehicle_no')
            ->paginate(auth()->user()->per_page ?? config('services.per_page', 10));

        return view('pages.vehicle', compact('vehicles'));
    }

    public function create(): View
    {
        return view('pages.create-vehicle');
    }

    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        Vehicle::create($request->validated());

        $request->session()->flash('success', 'Vehicle created successfully.');

        return redirect()->route('vehicle.index');
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('pages.edit-vehicle', compact('vehicle'));
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($request->validated());

        $request->session()->flash('success', 'Vehicle updated successfully.');

        return redirect()->route('vehicle.index');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();

        return redirect()->route('vehicle.index')->with('success', 'Vehicle deleted successfully.');
    }
}
