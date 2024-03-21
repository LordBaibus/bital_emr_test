<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\MedicalCertificateOutPatientRequest;
use App\Models\Patients\MedicalCertificateOutPatient;
use App\Models\Patients\Patient;
use Carbon\Carbon;

class MedicalCertificateOutPatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.medical-certificates.out-patients.index', compact('patients'));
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
    public function store(MedicalCertificateOutPatientRequest $request)
    {
        $year = Carbon::now()->format('Y');

        $validated = $request->validated();

        $patient = Patient::findOrFail($request->patient);

        $count = $patient->documentCount->medical_certificate_out_patient_count;

        $validated['certificate_number'] = 'MC' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $medicalCertificateOutPatient = MedicalCertificateOutPatient::make($validated);
        $medicalCertificateOutPatient->patient()->associate($patient);
        $medicalCertificateOutPatient->save();

        $patient->documentCount()->update([
            'medical_certificate_out_patient_count' => $count + 1
        ]);
        
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $medicalCertificates = $patient->medicalCertificateOutPatients()->latest()->get();
        return view('patients.medical-certificates.out-patients.show', compact('medicalCertificates', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MedicalCertificateOutPatient $medicalCertificateOutPatient)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MedicalCertificateOutPatientRequest $request, MedicalCertificateOutPatient $record)
    {
        $validated = $request->validated();

        $record->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalCertificateOutPatient $medicalCertificateOutPatient)
    {

        //$medicalCertificateOutPatient = MedicalCertificateOutPatient::findOrFail($id);
        $medicalCertificateOutPatient->delete();

        return back();
    }
}
