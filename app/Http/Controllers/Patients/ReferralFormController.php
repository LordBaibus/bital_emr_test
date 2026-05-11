<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\ReferralFormRequest;
use App\Models\Patients\Patient;
use App\Models\Patients\ReferralForm;
use App\Models\References\Diagnosis;
use App\Models\References\Remarks;
use App\Models\References\Remarksmedication;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReferralFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all()->unique('full_name');
        return view('patients.referral-forms.index', compact('patients'));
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

        return back()->with('status', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $referral = DB::table('referral_forms')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results
        $items = Diagnosis::all();
        $items1 = Remarksmedication::all();
        $settings = Setting::first();
        $referralForms = $patient->referralForms()->latest()->get();
        return view('patients.referral-forms.show', compact('referralForms','items','items1', 'referral', 'patient', 'settings'));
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
        
        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReferralForm $referralForm)
    {
        $referralForm->delete();

        return back()->with('status', 'deleted');
    }
}
