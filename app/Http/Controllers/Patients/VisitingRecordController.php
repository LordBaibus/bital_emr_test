<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\VisitingRecordRequest;
use App\Models\Patients\Patient;
use App\Models\Patients\VisitingRecord;
use Carbon\Carbon;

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
        $year = Carbon::now()->format('Y');

        $validated = $request->validated();

        $patient = Patient::findOrFail($request->patient);

        $count = $patient->documentCount->visiting_record_count;

        $validated['visit_number'] = 'VR'. $year. str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $visitingRecord = VisitingRecord::make($validated);
        $visitingRecord->patient()->associate($patient);
        $visitingRecord->save();

        $patient->documentCount()->update([
            'visiting_record_count' => $count + 1
        ]);

        return back();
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
