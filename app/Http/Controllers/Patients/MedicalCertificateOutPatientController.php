<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\MedicalCertificateOutPatientRequest;
use App\Models\MedicalCertificateOutPatient;
use App\Models\Patient;
use Carbon\Carbon;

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
        $year = Carbon::now()->format('Y');

        $validated = $request->validated();
        $patient = Patient::findOrFail($request->patient);

        if ($patient->medicalCertificateOutPatient()->exists()) {
            $count = $patient->medicalCertificateOutPatient()->latest()->take(1)->pluck('id')->first();
        } else {
            $count = 0;
        }

        $validated['certificate_number'] = 'MC'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);
        $validated['count'] = $count + 1;

        $medicalCertificateOutPatient = MedicalCertificateOutPatient::make($validated);
        $medicalCertificateOutPatient->patient()->associate($patient);

        //dd($validated, $medicalCertificateOutPatient);
        $medicalCertificateOutPatient->save();

        return back();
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
    public function destroy(MedicalCertificateOutPatient $record)
    {

        //$medicalCertificateOutPatient = MedicalCertificateOutPatient::findOrFail($id);
        $record->delete();

        return back();
    }
}
