<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGatePassRequest;
use App\Models\Driver;
use App\Models\GatePass;
use App\Models\Sale;
use App\Models\Vehicle;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GatePassController extends Controller
{
    /**
     * List all gate passes issued.
     */
    public function index(): View
    {
        $gatePasses = GatePass::with(['sale.customer', 'driver', 'vehicle'])
            ->orderByDesc('id')
            ->paginate(auth()->user()->per_page ?? config('services.per_page', 10));

        return view('pages.gate-pass', compact('gatePasses'));
    }

    /**
     * Show the form for creating a gate pass for a specific sale.
     */
    public function create(Sale $sale): View
    {
        $sale->load('customer', 'products');
        $drivers = Driver::orderBy('name')->get();
        $vehicles = Vehicle::orderBy('vehicle_no')->get();

        return view('pages.create-gate-pass', compact('sale', 'drivers', 'vehicles'));
    }

    /**
     * Store a newly created gate pass for a sale.
     */
    public function store(StoreGatePassRequest $request, Sale $sale): RedirectResponse
    {
        $gatePass = DB::transaction(function () use ($request, $sale) {
            $driverId = $request->driver_id;
            if ($driverId === 'new' || ($driverId === null && $request->filled('driver_name'))) {
                $driver = Driver::create([
                    'owner_id' => auth()->id(),
                    'name' => $request->driver_name,
                    'cnic' => $request->driver_cnic,
                    'mobile' => $request->driver_mobile,
                ]);
                $driverId = $driver->id;
            }

            $vehicleId = $request->vehicle_id;
            if ($vehicleId === 'new' || ($vehicleId === null && $request->filled('vehicle_no'))) {
                $vehicle = Vehicle::create([
                    'owner_id' => auth()->id(),
                    'vehicle_no' => $request->vehicle_no,
                    'vehicle_type' => $request->vehicle_type,
                ]);
                $vehicleId = $vehicle->id;
            }

            $gatePassNo = $this->nextGatePassNumber();

            return GatePass::create([
                'owner_id' => auth()->id(),
                'sale_id' => $sale->id,
                'driver_id' => $driverId,
                'vehicle_id' => $vehicleId,
                'gate_pass_no' => $gatePassNo,
                'date' => $request->date,
                'remarks' => $request->remarks,
            ]);
        });

        $request->session()->flash('success', 'Gate pass created successfully.');

        return redirect()->route('gate-pass.show', $gatePass->id);
    }

    /**
     * Display the specified gate pass (with a print button).
     */
    public function show(GatePass $gatePass): View
    {
        $gatePass->load('sale.customer', 'sale.products', 'driver', 'vehicle');
        $hide = true;

        return view('pages.view-gate-pass', compact('gatePass', 'hide'));
    }

    /**
     * Generate the printable gate pass PDF.
     */
    public function generatePDF($id)
    {
        $gatePass = GatePass::with('sale.customer', 'sale.products', 'driver', 'vehicle')->findOrFail($id);
        $hide = false;

        $pdf = Pdf::loadView('pages.gate-pass-print', compact('gatePass', 'hide'));

        return $pdf->download('gate-pass-'.$gatePass->gate_pass_no.'.pdf');
    }

    /**
     * Remove the specified gate pass.
     */
    public function destroy(GatePass $gatePass): RedirectResponse
    {
        $gatePass->delete();

        return redirect()->route('gate-pass.index')->with('success', 'Gate pass deleted successfully.');
    }

    protected function nextGatePassNumber(): string
    {
        $next = (GatePass::where('owner_id', auth()->id())->max('id') ?? 0) + 1;

        return 'GP-'.str_pad($next, 5, '0', STR_PAD_LEFT);
    }
}
