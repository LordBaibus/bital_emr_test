<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\ProcedureFormRequest;
use App\Models\Patients\Patient;
use App\Models\Patients\ProcedureForm;

class ProcedureFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.procedure-forms.index', compact('patients'));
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
    public function store(ProcedureFormRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $procedureForms = $patient->procedureForms()->latest()->get();
        return view('patients.procedure-forms.show', compact('procedureForms', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProcedureForm $procedureForm)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProcedureFormRequest $request, ProcedureForm $procedureForm)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProcedureForm $procedureForm)
    {
        //
    }
}
