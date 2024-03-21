<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\ClinicalAbstractRequest;
use App\Models\Patients\ClinicalAbstract;
use App\Models\Patients\Patient;
use Carbon\Carbon;

class ClinicalAbstractController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.clinical-abstracts.index', compact('patients'));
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
    public function store(ClinicalAbstractRequest $request)
    {
        $year = Carbon::now()->format('Y');

        $validated = $request->validated();

        $patient = Patient::findOrFail($request->patient);

        $count = $patient->documentCount->clinical_abstract_count;

        $validated['abstract_number'] = 'ABSTRACT' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $clinicalAbstract = ClinicalAbstract::make($validated);
        $clinicalAbstract->patient()->associate($patient);
        $clinicalAbstract->save();

        $patient->documentCount()->update([
            'clinical_abstract_count' => $count + 1
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $clinicalAbstracts = $patient->clinicalAbstracts()->latest()->get();
        return view('patients.clinical-abstracts.show', compact('clinicalAbstracts', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClinicalAbstract $clinicalAbstract)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClinicalAbstractRequest $request, ClinicalAbstract $clinicalAbstract)
    {
        $validated = $request->validated();

        $clinicalAbstract->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClinicalAbstract $clinicalAbstract)
    {
        $clinicalAbstract->delete();

        return back();
    }
}
