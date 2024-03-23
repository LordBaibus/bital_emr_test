<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\MedicalClearanceRequest;
use App\Models\Patients\MedicalClearance;
use App\Models\Patients\Patient;
use Carbon\Carbon;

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
        $year = Carbon::now()->format('Y');

        $validated = $request->validated();

        $patient = Patient::findOrFail($request->patient);

        $count = $patient->documentCount->medical_clearance_count;

        $validated['clearance_number'] = 'CL' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $medicalClearance = MedicalClearance::make($validated);
        $medicalClearance->patient()->associate($patient);
        $medicalClearance->save();

        $patient->documentCount()->update([
            'medical_clearance_count' => $count + 1
        ]);

        return back();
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
