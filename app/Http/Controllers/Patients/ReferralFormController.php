<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\ReferralFormRequest;
use App\Models\Patients\Patient;
use App\Models\Patients\ReferralForm;
use App\Models\Setting;
use Carbon\Carbon;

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
        $year = Carbon::now()->format('Y');
        $validated = $request->validated();
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->referral_forms_count;

        $validated['referral_number'] = 'RL'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        foreach($validated as $key => $value) {
            if($value === null) {
                $validated[$key] = '';
            }
        }

        $patient->referralForms()->create($validated);

        $patient->documentCount()->update([
            'referral_forms_count' => $count + 1
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $settings = Setting::first();
        $referralForms = $patient->referralForms()->latest()->get();
        return view('patients.referral-forms.show', compact('referralForms', 'patient', 'settings'));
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
        $validated = $request->validated();

        foreach($validated as $key => $value) {
            if($value === null) {
                $validated[$key] = '';
            }
        }

        $referralForm->update($validated);
        
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReferralForm $referralForm)
    {
        $referralForm->delete();

        return back();
    }
}
