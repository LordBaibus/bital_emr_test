<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\LaboratoryRequest;
use App\Http\Requests\Patients\LaboratoryFormRequest;
use App\Models\Patients\Patient;
use App\Models\Setting;
use Carbon\Carbon;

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
        $year = Carbon::now()->format('Y');
        $validated = $request->validated();
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->laboratory_request_count;

        foreach($validated as $key => $value) {
            if ($value === null) {
                $validated[$key] = '';
            }
        }

        $validated['request_number'] = 'REQUEST'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);
        $validated['date_created'] = Carbon::now()->format('d-m-Y');

        $patient->laboratoryRequests()->create($validated);

        $patient->documentCount()->update([
            'laboratory_request_count' => $count + 1
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $settings = Setting::first();
        $laboratoryRequests = $patient->laboratoryRequests()->latest()->get();
        return view('patients.laboratory-requests.show', compact('laboratoryRequests', 'patient', 'settings'));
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
        $validated = $request->validated();

        foreach($validated as $key => $value) {
            if ($value === null) {
                $validated[$key] = '';
            }
        }

        $laboratoryRequest->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaboratoryRequest $laboratoryRequest)
    {
        $laboratoryRequest->delete();

        return back();
    }
}
