<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisitingRecordRequest;
use App\Models\Patient;
use App\Models\VisitingRecord;
use Illuminate\Http\Request;

class VisitingRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.visiting-records.index', compact('patients'));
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
    public function store(VisitingRecordRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $visitingRecords = $patient->visitingRecords()->latest()->get();
        return view('patients.visiting-records.show', compact('visitingRecords', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VisitingRecord $visitingRecord)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VisitingRecordRequest $request, VisitingRecord $visitingRecord)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VisitingRecord $visitingRecord)
    {
        //
    }
}
