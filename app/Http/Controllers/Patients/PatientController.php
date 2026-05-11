<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\PatientRequest;
use App\Models\Diagnosis;
use App\Models\Patients\Patient;
use App\Models\Patients\VisitingRecord;
use App\Models\Remarks;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all()->unique('full_name'); // Ensure uniqueness by patient ID
    
        return view('patients.patient-informations.index', compact('patients'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $typeOfTransaction = DB::table('type_of_transactions')->pluck('name');
        return view('patients.patient-informations.create', compact('typeOfTransaction'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PatientRequest $request)
    {
        $validated = $request->validated();
        $validated['type_of_transaction'] = str_replace('-hmo', '', $request->validated('type_of_transaction'));
        $previousUrl = $request->previousUrl;
        $validated['first_name'] = ucwords($validated['first_name']);
        $validated['middle_name'] = ucwords($validated['middle_name']);
        $validated['last_name'] = ucwords($validated['last_name']);
     
        if (DB::table('type_of_transactions')->where('name', $validated['type_of_transaction'])->doesntExist()) {
            if ($validated['type_of_transaction'] != 'NC' && 
                $validated['type_of_transaction'] != 'GCash' && 
                $validated['type_of_transaction'] != 'Cash') {
                DB::table('type_of_transactions')->insert([
                    'name' => $validated['type_of_transaction']
                ]);
            }
        }
        $validated = $request->validated();
        $patient = Patient::create($validated);
        $patient->documentCount()->create();

        return str_contains($previousUrl, 'patients') ? redirect(route('patients.index'))->with('status', 'saved') : redirect(route('dashboard'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edits(VisitingRecord $visitingRecord)
    {
        return view('patients.patient-informations.edit_visiting', compact('visitingRecord')); // Show the form for editing
    }
    
    public function edit(Patient $patient)
    {
        
        $typeOfTransaction = DB::table('type_of_transactions')->pluck('name');
        return view('patients.patient-informations.edit', compact('patient', 'typeOfTransaction'));
    }

    public function updates(Request $request, VisitingRecord $visitingRecord)
    {
        $request->validate([
            'visit_date' => 'required|date',
            'assessment' => 'required|string',
            // Add other validation rules as needed
        ]);

        $visitingRecord->update($request->all());

        return redirect()->route('patients.index')->with('success', 'Record updated successfully.');
    }

    
    public function show(Patient $patient)
    {
        $items = Diagnosis::all();
        $items1 = Remarks::all();
        session(['patient' => $patient]);
        $visitingRecord = DB::table('visiting_records')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results
        $typeOfTransaction = DB::table('type_of_transactions')->pluck('name');
        $visitingRecords = $patient->visitingRecords()->latest()->get();
        return view('patients.patient-informations.view', compact('visitingRecords','patient', 'items','items1', 'typeOfTransaction'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(PatientRequest $request, Patient $patient)
    {
        $validated = $request->validated();
        $validated['type_of_transaction'] = str_replace('-hmo', '', $request->validated('type_of_transaction'));
        $validated['first_name'] = ucwords($validated['first_name']);
        $validated['middle_name'] = ucwords($validated['middle_name']);
        $validated['last_name'] = ucwords($validated['last_name']);

        if (DB::table('type_of_transactions')->where('name', $validated['type_of_transaction'])->doesntExist()) {
            if ($validated['type_of_transaction'] != 'NC' && 
                $validated['type_of_transaction'] != 'GCash' && 
                $validated['type_of_transaction'] != 'Cash') {
                DB::table('type_of_transactions')->insert([
                    'name' => $validated['type_of_transaction']
                ]);
            }
        }

        $patient->update($validated);

        return redirect(route('patients.index'))->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect(route('patients.index'))->with('status', 'deleted');
    }
    public function destroys(VisitingRecord $visitingRecord)
    {
        $visitingRecord->delete();

        return back()->with('status', 'deleted');
    }

    public function select(Patient $patient)
    {
        session(['patients' => $patient]);

        return back();
    }

    public function remove()
    {
        if (session()->has('patient')) {
            session()->forget('patient');
        }
    
        // Redirect to the named route 'patients.patient-informations.index'
        return redirect()->route('patients.index');
    }
}
