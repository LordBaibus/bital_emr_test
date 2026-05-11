<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\MedicalCertificateInPatientRequest;
use App\Models\Patients\MedicalCertificateInPatient;
use App\Models\Patients\Patient;
use App\Models\References\Diagnosis;
use App\Models\References\Remarks;
use App\Models\References\Remarksmedication;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MedicalCertificateInPatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all()->unique('full_name');
        return view('patients.medical-certificates.in-patients.index', compact('patients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MedicalCertificateInPatientRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->medical_certificate_in_patient_count;
        $validated = $request->validated();

        $validated['certificate_number'] = 'MC'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        foreach($validated as $key => $value) {
            if($value === null) {
                $validated[$key] = '';
            }
        }

        $patient->medicalCertificateInPatients()->create($validated);

        $patient->documentCount()->update([
            'medical_certificate_in_patient_count' => $count + 1
        ]);

        return back()->with('status', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $medical = DB::table('medical_certificate_in_patients')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results
        $items = Diagnosis::all();
        $items1 = Remarksmedication::all();
        $settings = Setting::first();
        $medicalCertificateInPatients = $patient->medicalCertificateInPatients()->latest()->get();
        return view('patients.medical-certificates.in-patients.show', compact('medicalCertificateInPatients','items','items1','medical', 'patient', 'settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MedicalCertificateInPatientRequest $request, MedicalCertificateInPatient $medicalCertificateInPatient)
    {
        $validated = $request->validated();

        foreach($validated as $key => $value) {
            if($value === null) {
                $validated[$key] = '';
            }
        }

        $medicalCertificateInPatient->update($validated);

        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalCertificateInPatient $medicalCertificateInPatient)
    {
        $medicalCertificateInPatient->delete();

        return back()->with('status', 'deleted');
    }
}
