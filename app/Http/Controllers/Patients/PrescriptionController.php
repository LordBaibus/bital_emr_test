<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\Prescription;
use App\Http\Requests\Patients\PrescriptionRequest;
use App\Models\Patients\Patient;
use App\Models\Setting;
use Carbon\Carbon;

class PrescriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.prescriptions.index', compact('patients'));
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
    public function store(PrescriptionRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $validated = $request->validated();
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->prescription_count;

        $validated['prescription_number'] = 'PR'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $patient->prescriptions()->create($validated);

        $patient->documentCount()->update([
            'prescription_count' => $count + 1
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $settings = Setting::first();
        $prescriptions = $patient->prescriptions()->latest()->get();
        return view('patients.prescriptions.show', compact('prescriptions', 'patient', 'settings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prescription $prescription)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PrescriptionRequest $request, Prescription $prescription)
    {
        $validated = $request->validated();

        if($request->update_option === 'new') {
            $this->store($request);
        } else {
            $prescription->update($validated);
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return back();
    }
}
