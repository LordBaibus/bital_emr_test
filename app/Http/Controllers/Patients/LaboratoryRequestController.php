<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\LaboratoryRequest;
use App\Http\Requests\Patients\LaboratoryFormRequest;
use App\Models\Patients\Patient;

class LaboratoryRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.laboratory-requests.index', compact('patients'));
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
    public function store(LaboratoryFormRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $laboratoryRequests = $patient->laboratoryRequests()->latest()->get();
        return view('patients.laboratory-requests.show', compact('laboratoryRequests', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LaboratoryRequest $laboratoryRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LaboratoryFormRequest $request, LaboratoryRequest $laboratoryRequest)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaboratoryRequest $laboratoryRequest)
    {
        //
    }
}
