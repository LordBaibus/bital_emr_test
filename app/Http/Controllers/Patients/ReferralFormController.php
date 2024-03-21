<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\ReferralFormRequest;
use App\Models\Patients\Patient;
use App\Models\Patients\ReferralForm;

class ReferralFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.referral-forms.index', compact('patients'));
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
    public function store(ReferralFormRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $referralForms = $patient->referralForms()->latest()->get();
        return view('patients.referral-forms.show', compact('referralForms', 'patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReferralForm $referralForm)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReferralFormRequest $request, ReferralForm $referralForm)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReferralForm $referralForm)
    {
        //
    }
}
