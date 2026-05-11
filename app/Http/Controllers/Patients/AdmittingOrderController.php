<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\AdmittingOrder;
use App\Http\Requests\Patients\AdmittingOrderRequest;
use App\Models\Patients\Patient;
use App\Models\References\Medications;
use App\Models\References\Remarksmedication;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdmittingOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all()->unique('full_name');
        return view('patients.admitting-orders.index', compact('patients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdmittingOrderRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->admitting_orders_count;
        $validated = $request->validated();

        $validated['order_number'] = 'ORDER'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);
        $validated['admission'] = $patient->appointments()->latest()->first()?->clinic ? $patient->appointments()->latest()->first()?->clinic : 'N/A';

        $patient->admittingOrders()->create($validated);

        
        $patient->documentCount()->update([
            'admitting_orders_count' => $count + 1
        ]);

        return back()->with('status', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $admitting = DB::table('admitting_orders')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results
        $items = Remarksmedication::all();
        $medications = Medications::all();

        $settings = Setting::first();
        $admittingOrders = $patient->admittingOrders()->latest()->get();
        return view('patients.admitting-orders.show', compact('admittingOrders','admitting', 'patient', 'settings','medications','items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdmittingOrderRequest $request, AdmittingOrder $admittingOrder)
    {
        $validated = $request->validated();

        $admittingOrder->update($validated);

        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdmittingOrder $admittingOrder)
    {
        $admittingOrder->delete();

        return back()->with('status', 'deleted');
    }
}
