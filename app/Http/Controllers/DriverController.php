<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(): View
    {
        $drivers = Driver::orderBy('name')
            ->paginate(auth()->user()->per_page ?? config('services.per_page', 10));

        return view('pages.driver', compact('drivers'));
    }

    public function create(): View
    {
        return view('pages.create-driver');
    }

    public function store(StoreDriverRequest $request): RedirectResponse
    {
        Driver::create($request->validated());

        $request->session()->flash('success', 'Driver created successfully.');

        return redirect()->route('driver.index');
    }

    public function edit(Driver $driver): View
    {
        return view('pages.edit-driver', compact('driver'));
    }

    public function update(UpdateDriverRequest $request, Driver $driver): RedirectResponse
    {
        $driver->update($request->validated());

        $request->session()->flash('success', 'Driver updated successfully.');

        return redirect()->route('driver.index');
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        $driver->delete();

        return redirect()->route('driver.index')->with('success', 'Driver deleted successfully.');
    }
}
