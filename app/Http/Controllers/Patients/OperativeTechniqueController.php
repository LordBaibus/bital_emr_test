<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\OperativeTechniqueRequest;
use App\Models\Patients\OperativeTechnique;
use App\Models\Patients\Patient;
use Carbon\Carbon;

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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OperativeTechniqueRequest $request)
    {
        $year = Carbon::now()->format('Y');
        //dd($request->validated());
        $validated = $request->validated();

        $patient = Patient::findOrFail($request->patient);

        $count = $patient->documentCount->operative_technique_count;

        $validated['document_number'] = 'OR' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $operativeTechnique = OperativeTechnique::make($validated);
        $operativeTechnique->patient()->associate($patient);
        $operativeTechnique->save();

        $patient->documentCount()->update([
            'operative_technique_count' => $count + 1
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $operativeTechniques = $patient->operativeTechniques()->latest()->get();
        return view('patients.operative-techniques.show', compact('operativeTechniques', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OperativeTechnique $operativeTechnique)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OperativeTechniqueRequest $request, OperativeTechnique $operativeTechnique)
    {
        $validated  = $request->validated();
        $operativeTechnique->update($validated);
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OperativeTechnique $operativeTechnique)
    {
        $operativeTechnique->delete();

        return back();
    }
}
