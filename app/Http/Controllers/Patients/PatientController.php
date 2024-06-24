<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\PatientRequest;
use App\Models\Patients\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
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

        $patient = Patient::create($validated);
        $patient->documentCount()->create();

        return str_contains($previousUrl, 'patients') ? redirect(route('patients.index'))->with('status', 'saved') : redirect(route('dashboard'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)
    {
        $typeOfTransaction = DB::table('type_of_transactions')->pluck('name');
        return view('patients.patient-informations.edit', compact('patient', 'typeOfTransaction'));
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

    public function select(Patient $patient)
    {
        session(['patient' => $patient]);

        return back();
    }

    public function remove()
    {
        if (session()->has('patient')) {
            session()->forget('patient');
        }

        return back();
    }
}
