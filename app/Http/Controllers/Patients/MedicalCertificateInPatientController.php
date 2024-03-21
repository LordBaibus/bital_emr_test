<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\MedicalCertificateInPatientRequest;
use App\Models\Patients\MedicalCertificateInPatient;
use App\Models\Patients\Patient;

class MedicalCertificateInPatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.medical-certificates.in-patients.index', compact('patients'));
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
    public function store(MedicalCertificateInPatientRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $medicalCertificateInPatients = $patient->medicalCertificateInPatients()->latest()->get();
        return view('patients.medical-certificates.in-patients.show', compact('medicalCertificateInPatients', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MedicalCertificateInPatient $medicalCertificateInPatient)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MedicalCertificateInPatientRequest $request, MedicalCertificateInPatient $medicalCertificateInPatient)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalCertificateInPatient $medicalCertificateInPatient)
    {
        //
    }
}
