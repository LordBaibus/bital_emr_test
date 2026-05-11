<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\LaboratoryRequest;
use App\Http\Requests\Patients\LaboratoryFormRequest;
use App\Models\Patients\Patient;
use App\Models\Setting;
use App\Models\Laboratory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaboratoryRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all()->unique('full_name');
        
        return view('patients.laboratory-requests.index', compact('patients'));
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
        $diagnosticDate = $request->input('diagnostic_date');

if ($diagnosticDate) {
    $validated['diagnostic_date'] = date('Y-m-d', strtotime($diagnosticDate));
} else {
    $validated['diagnostic_date'] = null;
}
    
        $patient->laboratoryRequests()->create($validated);

        $patient->documentCount()->update([
            'laboratory_request_count' => $count + 1
        ]);

        return back()->with('status', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {

        $status = Laboratory::all()->unique('status');
        $description = Laboratory::all()->unique('status');
        $laboratoryRequest = DB::table('laboratory_requests')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results
        $settings = Setting::first();
        $laboratoryRequests = $patient->laboratoryRequests()->latest()->get();
        return view('patients.laboratory-requests.show', compact('laboratoryRequests','laboratoryRequest' ,'status', 'description', 'patient', 'settings'));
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
        $diagnosticDate = $request->input('diagnostic_date');

        if ($diagnosticDate) {
            $validated['diagnostic_date'] = date('Y-m-d', strtotime($diagnosticDate));
        } else {
            $validated['diagnostic_date'] = null;
        }
            
        

        $laboratoryRequest->update($validated);

        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaboratoryRequest $laboratoryRequest)
    {
        $laboratoryRequest->delete();

        return back()->with('status', 'deleted');
    }
}
