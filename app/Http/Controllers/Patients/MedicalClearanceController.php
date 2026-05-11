<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\MedicalClearanceRequest;
use App\Models\Patients\MedicalClearance;
use App\Models\Patients\Patient;
use App\Models\References\Clearance;
use App\Models\References\Diagnosis;
use App\Models\References\Remarks;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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
     * Store a newly created resource in storage.
     */
    public function store(MedicalClearanceRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $validated = $request->validated();
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->medical_clearance_count;


        $validated['clearance_number'] = 'CL' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        foreach($validated as $key => $value) {
            if($value === '') {
                $validated[$key] = '';
            }
        }

        $patient->medicalClearances()->create($validated);

        $patient->documentCount()->update([
            'medical_clearance_count' => $count + 1
        ]);

        return back()->with('status', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $clearance = DB::table('medical_clearances')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results
        $settings = Setting::first();
        $items = Diagnosis::all();
        $medical = MedicalClearance::all();
        $items1 = Remarks::all();
        $clearance_items = Clearance::all();
        $medicalClearances = $patient->medicalClearances()->latest()->get();
        return view('patients.medical-clearances.show', compact('medicalClearances','items','medical' ,'clearance_items','items1','clearance', 'patient', 'settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MedicalClearanceRequest $request, MedicalClearance $medicalClearance)
    {
        $validated = $request->validated();

        foreach($validated as $key => $value) {
            if($value === '') {
                $validated[$key] = '';
            }
        }

        $medicalClearance->update($validated);

        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalClearance $medicalClearance)
    {
        $medicalClearance->delete();

        return back()->with('status', 'deleted');
    }
}
