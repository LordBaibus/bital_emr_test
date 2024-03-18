<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\ClinicalAbstractRequest;
use App\Models\ClinicalAbstract;
use App\Models\Patient;

class ClinicalAbstractController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.clinical-abstract.index', compact('patients'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ClinicalAbstract $clinicalAbstract)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClinicalAbstract $clinicalAbstract)
    {
        //
    }
}
