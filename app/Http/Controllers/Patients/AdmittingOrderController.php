<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\AdmittingOrder;
use App\Http\Requests\Patients\AdmittingOrderRequest;
use App\Models\Patients\Patient;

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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $admittingOrders = $patient->admittingOrders()->latest()->get();
        return view('patients.admitting-orders.show', compact('admittingOrders', 'patient'));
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdmittingOrder $admittingOrder)
    {
        //
    }
}
