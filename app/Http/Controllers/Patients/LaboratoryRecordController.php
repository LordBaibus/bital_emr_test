<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\LaboratoryRecord;
use App\Http\Requests\Patients\LaboratoryRecordRequest;
use App\Models\Patients\Patient;
use Carbon\Carbon;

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
        $year = Carbon::now()->format('Y');
        $validated = $request->validated();
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->laboratory_record_count;

        $validated['document_number'] = 'LR'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        if (array_key_exists('laboratory_image', $validated)) {
            $path = $validated['laboratory_image']->getRealPath();
            $mimeType = $validated['laboratory_image']->getMimeType();
            $imageToSave = file_get_contents($path);
            $base64 = base64_encode($imageToSave);
            $validated['laboratory_image'] = 'data:'.$mimeType.';base64,'.$base64;
        }

        $laboratoryRecord = LaboratoryRecord::make($validated);
        $laboratoryRecord->patient()->associate($patient);
        $laboratoryRecord->save();


        $patient->documentCount()->update([
            'laboratory_record_count' => $count + 1
        ]);

        return back();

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
        $validated = $request->validated();

        if (array_key_exists('laboratory_image', $validated)) {
            $path = $validated['laboratory_image']->getRealPath();
            $mimeType = $validated['laboratory_image']->getMimeType();
            $imageToSave = file_get_contents($path);
            $base64 = base64_encode($imageToSave);
            $validated['laboratory_image'] = 'data:'.$mimeType.';base64,'.$base64;
        }

        $laboratoryRecord->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaboratoryRecord $laboratoryRecord)
    {
        $laboratoryRecord->delete();

        return back();
    }
}
