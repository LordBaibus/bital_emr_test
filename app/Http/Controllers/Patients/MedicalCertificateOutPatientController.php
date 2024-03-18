<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\MedicalCertificateOutPatientRequest;
use App\Models\MedicalCertificateOutPatient;
use App\Models\Patient;
use Illuminate\Support\Traits\Dumpable;

class MedicalCertificateOutPatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.medical-certificate.out-patient.index', compact('patients'));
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
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $medicalCertificates = $patient->medicalCertificateOutPatient()->latest()->get();
        return view('patients.medical-certificate.out-patient.show', compact('medicalCertificates', 'patient'));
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
    public function update(MedicalCertificateOutPatientRequest $request, MedicalCertificateOutPatient $medicalCertificateOutPatient)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalCertificateOutPatientRequest $medicalCertificateOutPatient)
    {
        //
    }
}
