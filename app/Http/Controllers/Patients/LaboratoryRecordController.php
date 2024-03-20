<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\LaboratoryRecord;
use App\Http\Requests\Patients\LaboratoryRecordRequest;
use App\Models\Patients\Patient;

class LaboratoryRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.laboratory-records.index', compact('patients'));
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
    public function store(LaboratoryRecordRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $laboratoryRecords = $patient->laboratoryRecords()->latest()->get();
        return view('patients.laboratory-records.show', compact('laboratoryRecords', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LaboratoryRecord $laboratoryRecord)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LaboratoryRecordRequest $request, LaboratoryRecord $laboratoryRecord)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaboratoryRecord $laboratoryRecord)
    {
        //
    }
}
