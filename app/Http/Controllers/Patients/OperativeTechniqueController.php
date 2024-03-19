<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\OperativeTechniqueRequest;
use App\Models\Patients\OperativeTechnique;
use App\Models\Patients\Patient;

class OperativeTechniqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.operative-technique.index', compact('patients'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(OperativeTechnique $operativeTechnique)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OperativeTechnique $operativeTechnique)
    {
        //
    }
}
