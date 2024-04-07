<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\AdmittingOrder;
use App\Http\Requests\Patients\AdmittingOrderRequest;
use App\Models\Patients\Patient;
use App\Models\Setting;
use Carbon\Carbon;

class AdmittingOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.admitting-orders.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdmittingOrderRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->admitting_orders_count;
        $validated = $request->Validated();

        $validated['order_number'] = 'ORDER'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);
        $validated['date_created'] = Carbon::now();

        $patient->admittingOrders()->create($validated);
        
        $patient->documentCount()->update([
            'admitting_orders_count' => $count + 1
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $settings = Setting::first();
        $admittingOrders = $patient->admittingOrders()->latest()->get();
        return view('patients.admitting-orders.show', compact('admittingOrders', 'patient', 'settings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdmittingOrder $admittingOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdmittingOrderRequest $request, AdmittingOrder $admittingOrder)
    {
        $validated = $request->validated();

        $admittingOrder->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdmittingOrder $admittingOrder)
    {
        $admittingOrder->delete();

        return back();
    }
}
