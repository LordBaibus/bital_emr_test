<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\MedicalCertificateOutPatientRequest;
use App\Models\Patients\MedicalCertificateOutPatient;
use App\Models\Patients\Patient;
use App\Models\References\Diagnosis;
use App\Models\References\Remarks;
use App\Models\References\Remarksmedication;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MedicalCertificateOutPatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all()->unique('full_name');
  
        return view('patients.medical-certificates.out-patients.index', compact('patients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MedicalCertificateOutPatientRequest $request)
    {
        $year = Carbon::now()->format('Y');

        $validated = $request->validated();

        $patient = Patient::findOrFail($request->patient);

        $count = $patient->documentCount->medical_certificate_out_patient_count;

        $validated['certificate_number'] = 'MC' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $patient->medicalCertificateOutPatients()->create($validated);

        $patient->documentCount()->update([
            'medical_certificate_out_patient_count' => $count + 1
        ]);
        
        return back()->with('status', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    
    {
        $medical = DB::table('medical_certificate_out_patients')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results
        $items = Diagnosis::all();
        $items1 = Remarksmedication::all();
        $settings = Setting::first();
        $medicalCertificates = $patient->medicalCertificateOutPatients()->latest()->get();
        return view('patients.medical-certificates.out-patients.show', compact('medicalCertificates','items','items1','medical', 'patient', 'settings'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(MedicalCertificateOutPatientRequest $request, MedicalCertificateOutPatient $medicalCertificateOutPatient)
    {
        $validated = $request->validated();

        $medicalCertificateOutPatient->update($validated);

        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalCertificateOutPatient $medicalCertificateOutPatient)
    {

        //$medicalCertificateOutPatient = MedicalCertificateOutPatient::findOrFail($id);
        $medicalCertificateOutPatient->delete();

        return back()->with('status', 'deleted');
    }
}
