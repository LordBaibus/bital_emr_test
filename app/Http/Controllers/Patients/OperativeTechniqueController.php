<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\OperativeTechniqueRequest;
use App\Models\Patients\OperativeTechnique;
use App\Models\Patients\Patient;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OperativeTechniqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.operative-techniques.index', compact('patients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OperativeTechniqueRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $validated = $request->validated();

        $patient = Patient::findOrFail($request->patient);

        $count = $patient->documentCount->operative_technique_count;

        $validated['record_number'] = 'OR' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $patient->operativeTechniques()->create($validated);

        $patient->documentCount()->update([
            'operative_technique_count' => $count + 1
        ]);

        return back()->with('status', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $operative = DB::table('operative_techniques')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results
        $settings = Setting::first();
        $operativeTechniques = $patient->operativeTechniques()->latest()->get();
        return view('patients.operative-techniques.show', compact('operativeTechniques', 'operative', 'patient', 'settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OperativeTechniqueRequest $request, OperativeTechnique $operativeTechnique)
    {
        $validated  = $request->validated();
        $operativeTechnique->update($validated);
        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OperativeTechnique $operativeTechnique)
    {
        $operativeTechnique->delete();

        return back()->with('status', 'deleted');
    }
}
