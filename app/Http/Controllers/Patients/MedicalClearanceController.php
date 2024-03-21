<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\MedicalClearanceRequest;
use App\Models\Patients\MedicalClearance;
use App\Models\Patients\Patient;

class MedicalClearanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.medical-clearances.index', compact('patients'));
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
    public function store(MedicalClearanceRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $medicalClearances = $patient->medicalClearances()->latest()->get();
        return view('patients.medical-clearances.show', compact('medicalClearances', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MedicalClearance $medicalClearance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MedicalClearanceRequest $request, MedicalClearance $medicalClearance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalClearance $medicalClearance)
    {
        //
    }
}
